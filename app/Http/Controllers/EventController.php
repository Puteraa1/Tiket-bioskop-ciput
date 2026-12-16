<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Repositories\EventRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EventController extends Controller
{
    public function __construct(
        protected EventRepository $eventRepository
    ) {}

    public function index(): View
    {
        $events = $this->eventRepository->allWithSeatCounts();
        return view('events.index', compact('events'));
    }

    public function create(): View
    {
        return view('events.create');
    }

    public function store(StoreEventRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        
        $aisleColumns = array_filter(
            array_map('intval', explode(',', $validated['aisle_columns'] ?? '')),
            fn($v) => $v > 0 && $v < (int)$validated['seat_columns']
        );
        $aisleRows = array_filter(
            array_map('intval', explode(',', $validated['aisle_rows'] ?? '')),
            fn($v) => $v > 0 && $v < (int)$validated['seat_rows']
        );

        $validated['aisle_config'] = [
            'after_columns' => array_slice(array_values(array_unique($aisleColumns)), 0, 3),
            'after_rows' => array_slice(array_values(array_unique($aisleRows)), 0, 3),
        ];

        $this->eventRepository->create($validated);
        return redirect()->route('events.index')->with('success', 'Event berhasil dibuat.');
    }

    public function show(int $id): View
    {
        $event = $this->eventRepository->findWithSeats($id);
        return view('events.show', compact('event'));
    }

    public function edit(int $id): View
    {
        $event = $this->eventRepository->findOrFail($id);
        $hasBooked = $event->seats()->where('status', 'booked')->exists();
        return view('events.edit', compact('event', 'hasBooked'));
    }

    public function update(UpdateEventRequest $request, int $id): RedirectResponse
    {
        $event = $this->eventRepository->findOrFail($id);
        $validated = $request->validated();

        $aisleColumns = array_filter(
            array_map('intval', explode(',', $validated['aisle_columns'] ?? '')),
            fn($v) => $v > 0 && $v < (int)$validated['seat_columns']
        );
        $aisleRows = array_filter(
            array_map('intval', explode(',', $validated['aisle_rows'] ?? '')),
            fn($v) => $v > 0 && $v < (int)$validated['seat_rows']
        );

        $newAisleConfig = [
            'after_columns' => array_slice(array_values(array_unique($aisleColumns)), 0, 3),
            'after_rows' => array_slice(array_values(array_unique($aisleRows)), 0, 3),
        ];

        $hasBooked = $event->seats()->where('status', 'booked')->exists();
        if ($hasBooked) {
            if ((int)$validated['seat_rows'] !== $event->seat_rows || (int)$validated['seat_columns'] !== $event->seat_columns) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Konfigurasi baris dan kolom kursi tidak dapat diubah karena sudah ada kursi yang dipesan.');
            }

            // Check if aisle changed
            $oldColumns = $event->aisle_columns;
            $oldRows = $event->aisle_rows;
            if ($oldColumns !== $newAisleConfig['after_columns'] || $oldRows !== $newAisleConfig['after_rows']) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Konfigurasi gang/aisle tidak dapat diubah karena sudah ada kursi yang dipesan.');
            }
        }

        $validated['aisle_config'] = $newAisleConfig;

        // If seat rows or columns changed and there are no booked seats, we need to regenerate seats!
        // To regenerate, we can delete the old available seats and let the update save, but wait:
        // How do we regenerate seats? Since the EventObserver only runs on created, if they edit it and change layout, we should manually recreate the seats.
        if ((int)$validated['seat_rows'] !== $event->seat_rows || (int)$validated['seat_columns'] !== $event->seat_columns) {
            // Delete old seats (all must be available since we verified hasBooked is false)
            $event->seats()->delete();
            
            // Re-generate seats manually
            $this->eventRepository->update($event, $validated);
            
            $rows = $event->seat_rows;
            $cols = $event->seat_columns;
            $seats = [];
            for ($r = 1; $r <= $rows; $r++) {
                $rowLetter = chr(64 + $r);
                for ($c = 1; $c <= $cols; $c++) {
                    $seats[] = [
                        'event_id' => $event->id,
                        'seat_code' => $rowLetter . $c,
                        'status' => 'available',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
            \App\Models\Seat::insert($seats);
        } else {
            $this->eventRepository->update($event, $validated);
        }

        return redirect()->route('events.index')->with('success', 'Event berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $event = $this->eventRepository->findOrFail($id);
        $hasBooked = $event->seats()->where('status', 'booked')->exists();

        if ($hasBooked) {
            return redirect()->route('events.index')->with('error', 'Event tidak dapat dihapus karena sudah ada tiket aktif.');
        }

        $this->eventRepository->delete($event);
        return redirect()->route('events.index')->with('success', 'Event berhasil dipindahkan ke Recycle Bin.');
    }

    public function trash(): View
    {
        $events = $this->eventRepository->onlyTrashedWithSeatCounts();
        return view('events.trash', compact('events'));
    }

    public function restore(int $id): RedirectResponse
    {
        $event = $this->eventRepository->findTrashedOrFail($id);
        $event->restore();
        return redirect()->route('events.trash')->with('success', 'Event berhasil dipulihkan.');
    }

    public function forceDelete(int $id): RedirectResponse
    {
        $event = $this->eventRepository->findTrashedOrFail($id);
        
        // Hapus paksa semua transaksi terkait dahulu karena tidak cascade di level DB
        $event->transactions()->delete();
        
        // Hapus event secara permanen (kursi akan terhapus otomatis karena cascadeOnDelete)
        $event->forceDelete();
        
        return redirect()->route('events.trash')->with('success', 'Event berhasil dihapus secara permanen.');
    }
}
