<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:sales.view', ['only' => ['index']]);
        $this->middleware('permission:sales.edit', ['only' => ['edit', 'update', 'destroy']]);
    }

    public function index(Request $request): View
    {
        $query = Order::with(['user', 'items.product']);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('id', is_numeric($search) ? (int) $search : 0)
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        return view('admin.orders.index', [
            'orders' => $query->latest()->paginate(10),
            'orderStats' => $this->orderStats(),
        ]);
    }

    /**
     * Headline numbers for the KPI cards: status breakdown, revenue (excluding
     * cancelled orders) and 6-month order/revenue series for the sparklines.
     */
    private function orderStats(): array
    {
        $byStatus = Order::selectRaw('status, COUNT(*) as orders, COALESCE(SUM(total_amount), 0) as amount')
            ->groupBy('status')->get()->keyBy('status');
        $count = fn (string $s) => (int) ($byStatus[$s]->orders ?? 0);
        $amount = fn (string $s) => (float) ($byStatus[$s]->amount ?? 0);

        $total = (int) $byStatus->sum('orders');
        $cancelled = $count('cancelled');
        $revenue = (float) $byStatus->sum('amount') - $amount('cancelled');

        $months = collect(range(5, 0))->mapWithKeys(fn ($i) => [now()->subMonths($i)->format('Y-m') => ['orders' => 0, 'revenue' => 0.0]])->all();
        Order::where('created_at', '>=', now()->subMonths(5)->startOfMonth())->get(['created_at', 'total_amount', 'status'])
            ->each(function ($order) use (&$months) {
                $key = $order->created_at?->format('Y-m');
                if ($key && isset($months[$key])) {
                    $months[$key]['orders']++;
                    if ($order->status !== 'cancelled') {
                        $months[$key]['revenue'] += (float) $order->total_amount;
                    }
                }
            });

        $pct = fn (array $series) => count($series) > 1 && $series[count($series) - 2] > 0
            ? ($series[count($series) - 1] - $series[count($series) - 2]) / $series[count($series) - 2] * 100
            : null;
        $monthlyCounts = array_column($months, 'orders');
        $monthlyRevenue = array_column($months, 'revenue');

        return [
            'total' => $total,
            'pending' => $count('pending'),
            'processing' => $count('processing'),
            'shipped' => $count('shipped'),
            'delivered' => $count('delivered'),
            'cancelled' => $cancelled,
            'pendingValue' => $amount('pending'),
            'revenue' => $revenue,
            'avgOrder' => ($total - $cancelled) > 0 ? $revenue / ($total - $cancelled) : 0,
            'todayCount' => Order::whereDate('created_at', today())->count(),
            'oldestPending' => Order::where('status', 'pending')->min('created_at'),
            'monthlyCounts' => $monthlyCounts,
            'monthlyRevenue' => $monthlyRevenue,
            'countChange' => $pct($monthlyCounts),
            'revenueChange' => $pct($monthlyRevenue),
        ];
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,processing,shipped,delivered,cancelled'],
        ]);

        $order->update($validated);

        return redirect()->route('admin.orders.index')->with('status', "Order <strong>#{$order->id}</strong> status set to <strong>" . ucfirst($order->status) . "</strong>.");
    }

    public function destroy(Order $order): RedirectResponse
    {
        $order->delete();

        return redirect()->route('admin.orders.index')->with('status', "Order <strong>#{$order->id}</strong> has been archived.");
    }

    public function receipt(Order $order): View
    {
        $order->load('user', 'items.product');
        return view('admin.orders.receipt', compact('order'));
    }
}
