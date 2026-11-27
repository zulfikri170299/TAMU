<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        // Halaman events.index dialihkan ke Data Tamu (guests.index)
        return redirect()->route('guests.index');
    }

    public function create()
    {
        return view('events.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'event_date' => 'nullable|date',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        // If setting this one active, optionally deactivate other if needed
        if ($validated['is_active']) {
            Event::query()->update(['is_active' => false]);
        }

        $event = Event::create($validated);

        return redirect()->route('guests.index')->with('success', "Nama Kegiatan '{$event->title}' berhasil ditambahkan!");
    }

    public function show(Event $event)
    {
        return redirect()->route('events.edit', $event);
    }

    public function edit(Event $event)
    {
        return view('events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'event_date' => 'nullable|date',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        if ($validated['is_active']) {
            Event::where('id', '!=', $event->id)->update(['is_active' => false]);
        }

        $event->update($validated);

        return redirect()->route('guests.index')->with('success', 'Data kegiatan berhasil diperbarui!');
    }

    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()->route('guests.index')->with('success', 'Kegiatan berhasil dihapus.');
    }

    public function setActive(Event $event)
    {
        Event::query()->update(['is_active' => false]);
        $event->update(['is_active' => true]);

        return back()->with('success', "Kegiatan aktif saat ini diubah ke: '{$event->title}'");
    }
}
