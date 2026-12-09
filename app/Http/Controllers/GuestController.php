<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGuestRequest;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GuestController extends Controller
{
    /**
     * Display the public list of active events.
     */
    public function index(): View
    {
        $events = Event::query()
            ->active()
            ->withCount('guests')
            ->orderBy('date')
            ->get();

        return view('guests.index', compact('events'));
    }

    /**
     * Show the guestbook form for the specified event.
     */
    public function create(Event $event): View
    {
        $recentGuests = $event->guests()
            ->latest()
            ->take(5)
            ->get();

        $totalGuests = $event->guests()->count();

        return view('guests.create', compact('event', 'recentGuests', 'totalGuests'));
    }

    /**
     * Store a new guest entry for the specified event.
     */
    public function store(StoreGuestRequest $request, Event $event): RedirectResponse
    {
        if (! $event->isActive()) {
            return redirect()
                ->route('guests.create', $event)
                ->with('error', 'Buku tamu kegiatan ini sudah ditutup karena kegiatan telah selesai.');
        }

        $event->guests()->create($request->validated());

        return redirect()
            ->route('guests.create', $event)
            ->with('success', 'Terima kasih, data Anda sudah tercatat di buku tamu kegiatan ini.');
    }
}
