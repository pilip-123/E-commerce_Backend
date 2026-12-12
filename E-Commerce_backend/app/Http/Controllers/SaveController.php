<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SaveController extends Controller
{
    /** Fixed exchange rate used to show tracker amounts in the chosen currency. */
    public const KHR_PER_USD = 4100;

    /** Note photo/video uploads: allowed extensions and size limits (KB). */
    private const IMAGE_TYPES = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    private const VIDEO_TYPES = ['mp4', 'webm', 'mov'];
    private const IMAGE_MAX_KB = 10 * 1024;
    private const VIDEO_MAX_KB = 50 * 1024;

    /** Show the signed-in user's saving tracker and load its database state. */
    public function saving(): View
    {
        $storedData = DB::table('saving_tracker_states')
            ->where('user_id', auth()->id())
            ->value('data');
        $trackerState = $storedData ? json_decode($storedData, true) : [];
        $trackerState = is_array($trackerState) ? $trackerState : [];
        $trackerState['entries'] = DB::table('saving_entries')
            ->where('user_id', auth()->id())
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->get()
            ->map(fn ($entry) => [
                'id' => $entry->client_id,
                'kind' => $entry->kind,
                'amount' => (float) $entry->amount,
                'currency' => $entry->currency,
                'category' => $entry->category,
                'date' => $entry->date,
                'note' => $entry->note,
                'source' => $entry->source,
                'planId' => $entry->plan_id,
            ])->values()->all();

        return view('admin.saveing.index', [
            'categories' => ['General', 'Emergency fund', 'Food', 'Transport', 'Bills', 'Shopping', 'Health', 'Travel', 'Other'],
            'planTypes' => ['Car', 'Motorcycle', 'Bike', 'Clothes', 'Trip', 'Other'],
            'currencies' => ['USD' => 'US Dollar ($)', 'KHR' => 'Cambodian Riel (៛)'],
            'exchangeRates' => ['USD' => 1, 'KHR' => self::KHR_PER_USD],
            'trackerState' => $storedData || $trackerState['entries'] ? $trackerState : null,
        ]);
    }

    /** Save the complete tracker state for the signed-in account. */
    public function saveState(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'data' => ['required', 'array'],
            'data.entries' => ['present', 'array', 'max:10000'],
            'data.entries.*.id' => ['required', 'string', 'max:100'],
            'data.entries.*.kind' => ['required', 'in:saved,spent'],
            'data.entries.*.amount' => ['required', 'numeric', 'min:0.01'],
            'data.entries.*.currency' => ['nullable', 'in:USD,KHR'],
            'data.entries.*.category' => ['required', 'string', 'max:100'],
            'data.entries.*.date' => ['required', 'date'],
            'data.entries.*.note' => ['nullable', 'string', 'max:1000'],
            'data.entries.*.source' => ['nullable', 'in:manual,plan'],
            'data.entries.*.planId' => ['nullable', 'string', 'max:100'],
            'data.plans' => ['present', 'array', 'max:1000'],
            'data.plans.*.id' => ['required', 'string', 'max:100'],
            'data.plans.*.name' => ['required', 'string', 'max:70'],
            'data.plans.*.type' => ['required', 'in:Car,Motorcycle,Bike,Clothes,Trip,Other'],
            'data.plans.*.price' => ['required', 'numeric', 'gt:0'],
            'data.plans.*.saved' => ['required', 'numeric', 'min:0'],
            'data.plans.*.deadline' => ['required', 'date'],
            'data.monthlyTargets' => ['present', 'array'],
            'data.monthlyTargets.*' => ['numeric', 'min:0'],
            'data.yearlyTargets' => ['present', 'array'],
            'data.yearlyTargets.*' => ['numeric', 'min:0'],
            'data.notes' => ['present', 'array', 'max:10000'],
            'data.notes.*.id' => ['required', 'string', 'max:100'],
            'data.notes.*.title' => ['required', 'string', 'max:100'],
            'data.notes.*.content' => ['nullable', 'string', 'max:100000'],
            'data.notes.*.savedAt' => ['required', 'date'],
            'data.notes.*.updatedAt' => ['nullable', 'date'],
            'data.notes.*.media' => ['nullable', 'array', 'max:20'],
            'data.notes.*.media.*.file' => ['required', 'string', 'max:100', 'regex:/^[A-Za-z0-9]+\.[A-Za-z0-9]+$/'],
            'data.notes.*.media.*.type' => ['required', 'in:image,video'],
            'data.notes.*.media.*.name' => ['nullable', 'string', 'max:255'],
            'data.notes.*.media.*.size' => ['nullable', 'integer', 'min:0'],
            'data.notes.*.revisions' => ['nullable', 'array', 'max:1000'],
            'data.notes.*.revisions.*.title' => ['required', 'string', 'max:100'],
            'data.notes.*.revisions.*.content' => ['nullable', 'string', 'max:100000'],
            'data.notes.*.revisions.*.savedAt' => ['required', 'date'],
            'data.notes.*.revisions.*.media' => ['nullable', 'array', 'max:20'],
            'data.notes.*.revisions.*.media.*.file' => ['required', 'string', 'max:100', 'regex:/^[A-Za-z0-9]+\.[A-Za-z0-9]+$/'],
            'data.notes.*.revisions.*.media.*.type' => ['required', 'in:image,video'],
            'data.notes.*.revisions.*.media.*.name' => ['nullable', 'string', 'max:255'],
            'data.notes.*.revisions.*.media.*.size' => ['nullable', 'integer', 'min:0'],
            'data.currency' => ['required', 'in:USD,KHR'],
            'data.amountBase' => ['nullable', 'in:USD'],
        ]);

        $entries = $validated['data']['entries'];
        $snapshot = $validated['data'];
        unset($snapshot['entries']);

        $allData = json_encode($validated['data'], JSON_THROW_ON_ERROR);
        if (strlen($allData) > 5_000_000) {
            throw ValidationException::withMessages([
                'data' => 'Tracker data is too large to save. Please remove some old notes or entries.',
            ]);
        }
        $encoded = json_encode($snapshot, JSON_THROW_ON_ERROR);

        DB::transaction(function () use ($request, $entries, $encoded): void {
            $userId = $request->user()->id;
            $entryIds = [];

            foreach ($entries as $entry) {
                $clientId = $entry['id'];
                $entryIds[] = $clientId;
                $createdAt = DB::table('saving_entries')
                    ->where('user_id', $userId)
                    ->where('client_id', $clientId)
                    ->value('created_at') ?? now();

                DB::table('saving_entries')->updateOrInsert(
                    ['user_id' => $userId, 'client_id' => $clientId],
                    [
                        'kind' => $entry['kind'],
                        'amount' => $entry['amount'],
                        'currency' => $entry['currency'] ?? 'USD',
                        'category' => $entry['category'],
                        'date' => $entry['date'],
                        'note' => $entry['note'] ?? null,
                        'source' => $entry['source'] ?? 'manual',
                        'plan_id' => $entry['planId'] ?? null,
                        'created_at' => $createdAt,
                        'updated_at' => now(),
                    ]
                );
            }

            $entriesToDelete = DB::table('saving_entries')->where('user_id', $userId);
            if ($entryIds) {
                $entriesToDelete->whereNotIn('client_id', $entryIds);
            }
            $entriesToDelete->delete();

            $state = DB::table('saving_tracker_states')->where('user_id', $userId)->first();
            if ($state) {
                DB::table('saving_tracker_states')->where('id', $state->id)->update([
                    'data' => $encoded,
                    'updated_at' => now(),
                ]);
            } else {
                DB::table('saving_tracker_states')->insert([
                    'user_id' => $userId,
                    'data' => $encoded,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        $this->pruneNoteMedia($request->user()->id, $validated['data']['notes']);

        return response()->json(['saved' => true]);
    }

    /** Store one photo or video for a note in the signed-in user's private folder. */
    public function uploadNoteMedia(Request $request): JsonResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:' . implode(',', [...self::IMAGE_TYPES, ...self::VIDEO_TYPES])],
        ], [
            'file.uploaded' => 'The server refused this file — it is larger than the PHP upload limit (' . ini_get('upload_max_filesize') . ').',
            'file.mimes' => 'Only photos (JPG, PNG, GIF, WebP) and videos (MP4, WebM, MOV) can be added.',
        ]);

        $file = $request->file('file');
        $extension = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension());
        $extension = $extension === 'qt' ? 'mov' : $extension;
        $type = in_array($extension, self::VIDEO_TYPES, true) ? 'video' : 'image';
        $maxKb = $type === 'video' ? self::VIDEO_MAX_KB : self::IMAGE_MAX_KB;

        if (! in_array($extension, [...self::IMAGE_TYPES, ...self::VIDEO_TYPES], true)) {
            throw ValidationException::withMessages(['file' => 'Only photos (JPG, PNG, GIF, WebP) and videos (MP4, WebM, MOV) can be added.']);
        }
        if ($file->getSize() > $maxKb * 1024) {
            throw ValidationException::withMessages(['file' => ucfirst($type) . 's can be up to ' . ($maxKb / 1024) . ' MB.']);
        }

        $name = Str::random(40) . '.' . $extension;
        $file->storeAs($this->noteMediaDir($request->user()->id), $name, 'local');

        return response()->json([
            'file' => $name,
            'type' => $type,
            'name' => Str::limit($file->getClientOriginalName(), 250, ''),
            'size' => $file->getSize(),
            'url' => route('admin.saving.notes.media.show', $name),
        ], 201);
    }

    /** Stream a note photo/video, only to the user who uploaded it (supports video seeking). */
    public function showNoteMedia(Request $request, string $file): BinaryFileResponse
    {
        $path = $this->noteMediaDir($request->user()->id) . '/' . basename($file);
        abort_unless(Storage::disk('local')->exists($path), 404);

        return response()->file(Storage::disk('local')->path($path), [
            'Cache-Control' => 'private, max-age=604800',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function noteMediaDir(int $userId): string
    {
        return 'saving-notes/' . $userId;
    }

    /**
     * Delete uploaded files that no note (or earlier version) uses any more.
     * Files younger than a day are kept so an unsaved draft does not lose its uploads.
     */
    private function pruneNoteMedia(int $userId, array $notes): void
    {
        $used = [];
        foreach ($notes as $note) {
            foreach ([$note, ...($note['revisions'] ?? [])] as $version) {
                foreach ($version['media'] ?? [] as $media) {
                    $used[$media['file']] = true;
                }
            }
        }

        $disk = Storage::disk('local');
        foreach ($disk->files($this->noteMediaDir($userId)) as $path) {
            if (! isset($used[basename($path)]) && $disk->lastModified($path) < now()->subDay()->getTimestamp()) {
                $disk->delete($path);
            }
        }
    }
}
