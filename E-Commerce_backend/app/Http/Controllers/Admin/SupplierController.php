<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PurchaseOrder;
use App\Models\PurchaseReturn;
use App\Models\Supplier;
use App\Services\TelegramService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SupplierController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:suppliers.view', ['only' => ['index', 'show']]);
        $this->middleware('permission:suppliers.create', ['only' => ['create', 'store']]);
        $this->middleware('permission:suppliers.edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:suppliers.delete', ['only' => ['destroy']]);
    }

    public function index(Request $request): View
    {
        $query = Supplier::withCount('purchaseOrders')->withSum('purchaseOrders', 'grand_total');

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('company', 'like', "%{$search}%")
                  ->orWhere('contact_person', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->has('status') && $request->input('status') !== '') {
            $status = filter_var($request->input('status'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($status !== null) {
                $query->where('status', $status);
            }
        }

        $suppliers = $query->latest()->paginate(10)->withQueryString();

        // Spend per month for the last 6 months (grouped in PHP so it works on any database).
        $since = now()->subMonths(5)->startOfMonth();
        $monthlySpend = collect(range(5, 0))->mapWithKeys(fn ($i) => [now()->subMonths($i)->format('Y-m') => 0.0])->all();
        PurchaseOrder::where('status', '!=', PurchaseOrder::STATUS_CANCELLED)
            ->where('order_date', '>=', $since)
            ->get(['order_date', 'grand_total'])
            ->each(function ($po) use (&$monthlySpend) {
                $key = $po->order_date->format('Y-m');
                if (array_key_exists($key, $monthlySpend)) {
                    $monthlySpend[$key] += (float) $po->grand_total;
                }
            });

        $topSupplier = Supplier::withSum(['purchaseOrders as spend' => fn ($q) => $q->where('status', '!=', PurchaseOrder::STATUS_CANCELLED)], 'grand_total')
            ->orderByDesc('spend')
            ->first();

        return view('admin.suppliers.index', [
            'suppliers' => $suppliers,
            'supplierCount' => Supplier::count(),
            'activeCount' => Supplier::where('status', true)->count(),
            'totalOrders' => PurchaseOrder::count(),
            'openOrders' => PurchaseOrder::whereIn('status', [
                PurchaseOrder::STATUS_PENDING, PurchaseOrder::STATUS_APPROVED, PurchaseOrder::STATUS_ORDERED, PurchaseOrder::STATUS_PARTIALLY_RECEIVED,
            ])->count(),
            'totalSpend' => PurchaseOrder::where('status', '!=', PurchaseOrder::STATUS_CANCELLED)->sum('grand_total'),
            'monthlySpend' => array_values($monthlySpend),
            'topSupplier' => $topSupplier && $topSupplier->spend > 0 ? $topSupplier : null,
        ]);
    }

    public function create(): View
    {
        return view('admin.suppliers.create', ['supplier' => new Supplier()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateSupplier($request);
        $data['image'] = $this->storeImage($request);

        $supplier = Supplier::create($data);

        try {
            app(TelegramService::class)->sendSupplierNotification($supplier, auth()->user()->name);
        } catch (\Throwable $e) {
            // Telegram failure should not block supplier creation
        }

        return redirect()->route('admin.suppliers.show', $supplier)
            ->with('status', "<strong>{$supplier->name}</strong> has been added successfully.");
    }

    public function show(Supplier $supplier): View
    {
        $supplier->load([
            'purchaseOrders.items',
            'purchaseOrders.creator',
            'purchaseReturns.items.product',
        ]);

        $orders = $supplier->purchaseOrders()
            ->with('items')
            ->latest()
            ->take(10)
            ->get();

        // KPI stats, computed from the already-loaded purchase orders.
        $pos = $supplier->purchaseOrders;
        $active = $pos->where('status', '!=', PurchaseOrder::STATUS_CANCELLED);
        $inTransitStatuses = [PurchaseOrder::STATUS_APPROVED, PurchaseOrder::STATUS_ORDERED, PurchaseOrder::STATUS_PARTIALLY_RECEIVED];
        $inTransit = $pos->whereIn('status', $inTransitStatuses);
        $payable = $pos->whereIn('status', [...$inTransitStatuses, PurchaseOrder::STATUS_RECEIVED])
            ->where('payment_status', '!=', PurchaseOrder::PAYMENT_PAID);

        $months = collect(range(5, 0))->mapWithKeys(fn ($i) => [now()->subMonths($i)->format('Y-m') => 0.0])->all();
        foreach ($active as $po) {
            $key = $po->order_date?->format('Y-m');
            if ($key && isset($months[$key])) {
                $months[$key] += (float) $po->grand_total;
            }
        }
        $monthlySpend = array_values($months);
        [$prev, $last] = array_slice($monthlySpend, -2);

        $stats = [
            'totalOrders' => $pos->count(),
            'received' => $pos->where('status', PurchaseOrder::STATUS_RECEIVED)->count(),
            'inTransit' => $inTransit->count(),
            'pending' => $pos->whereIn('status', [PurchaseOrder::STATUS_DRAFT, PurchaseOrder::STATUS_PENDING])->count(),
            'cancelled' => $pos->where('status', PurchaseOrder::STATUS_CANCELLED)->count(),
            'overdue' => $inTransit->filter(fn ($po) => $po->expected_delivery_date && $po->expected_delivery_date->lt(today()))->count(),
            'lastOrderDate' => $pos->max('order_date'),
            'totalAmount' => (float) $active->sum('grand_total'),
            'avgOrder' => $active->count() ? (float) $active->avg('grand_total') : 0,
            'monthlySpend' => $monthlySpend,
            'spendChange' => $prev > 0 ? ($last - $prev) / $prev * 100 : null,
            'pendingPayments' => (float) $payable->sum('grand_total'),
            'unpaidCount' => $payable->count(),
            'partialCount' => $payable->where('payment_status', PurchaseOrder::PAYMENT_PARTIAL)->count(),
        ];

        $returnedProducts = $supplier->purchaseReturns()
            ->where('status', PurchaseReturn::STATUS_COMPLETED)
            ->with('items.product')
            ->get()
            ->flatMap(fn ($return) => $return->items)
            ->groupBy('product_id')
            ->map(function ($items) {
                $first = $items->first();

                return [
                    'product' => $first->product,
                    'quantity' => $items->sum('quantity'),
                    'amount' => $items->sum('total'),
                ];
            })
            ->values();

        return view('admin.suppliers.show', [
            'supplier' => $supplier,
            'orders' => $orders,
            'stats' => $stats,
            'returnedProducts' => $returnedProducts,
        ]);
    }

    public function edit(Supplier $supplier): View
    {
        return view('admin.suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier): RedirectResponse
    {
        $data = $this->validateSupplier($request);
        $image = $this->storeImage($request);

        if ($image) {
            $this->deleteImage($supplier->image);
            $data['image'] = $image;
        }

        $supplier->update($data);

        return redirect()->route('admin.suppliers.show', $supplier)
            ->with('status', "<strong>{$supplier->name}</strong> has been updated successfully.");
    }

    public function destroy(Supplier $supplier): RedirectResponse
    {
        if ($supplier->purchaseOrders()->exists()) {
            return back()->withErrors(['supplier' => 'Cannot delete a supplier that has purchase orders. You can deactivate it instead.']);
        }

        $this->deleteImage($supplier->image);
        $supplier->delete();

        return redirect()->route('admin.suppliers.index')
            ->with('status', "<strong>{$supplier->name}</strong> has been deleted.");
    }

    private function validateSupplier(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'company' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:4096'],
            'status' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $validated['status'] = $request->boolean('status');

        return $validated;
    }

    private function storeImage(Request $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        return $request->file('image')->store('suppliers', 'public');
    }

    private function deleteImage(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
