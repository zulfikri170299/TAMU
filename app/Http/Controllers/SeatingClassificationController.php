<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\SeatingClassification;
use Illuminate\Http\Request;

class SeatingClassificationController extends Controller
{
    public function index(Request $request)
    {
        $events = Event::orderByDesc('created_at')->get();
        $selectedEventId = $request->input('event_id');

        $query = SeatingClassification::with(['event'])
            ->withCount([
                'guests as total_guests',
                'guests as present_guests' => function ($query) {
                    $query->where('attendance_status', 'hadir');
                },
                'guests as absent_guests' => function ($query) {
                    $query->where('attendance_status', 'tidak_hadir');
                },
            ]);

        if ($selectedEventId && $selectedEventId !== 'all') {
            $query->where('event_id', $selectedEventId);
        }

        $classifications = $query->orderBy('id', 'asc')->get();

        return view('classifications.index', compact('classifications', 'events', 'selectedEventId'));
    }

    public function create(Request $request)
    {
        $events = Event::orderBy('event_date', 'desc')->get();

        if ($events->isEmpty()) {
            return redirect()->route('events.create')->with('error', 'Silakan buat Nama Kegiatan terlebih dahulu sebelum membuat klasifikasi.');
        }

        $selectedEventId = $request->input('event_id') ?? (Event::where('is_active', true)->value('id') ?? $events->first()?->id);

        return view('classifications.create', compact('events', 'selectedEventId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'nullable|exists:events,id',
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'color_badge' => 'nullable|string|max:20',
        ]);

        if (empty($validated['event_id'])) {
            $validated['event_id'] = Event::where('is_active', true)->value('id') ?? Event::value('id');
        }

        $code = $request->filled('code')
            ? strtoupper(preg_replace('/[^a-zA-Z0-9]/', '', $request->code))
            : strtoupper(preg_replace('/[^a-zA-Z0-9]/', '', $request->name));

        if (empty($code)) {
            $code = 'KLAS';
        }
        $originalCode = $code;
        $count = 1;
        while (SeatingClassification::where('code', $code)->where('event_id', $validated['event_id'])->exists()) {
            $code = $originalCode.$count;
            $count++;
        }

        $validated['code'] = $code;
        $validated['capacity'] = null;

        if (empty($validated['color_badge'])) {
            $validated['color_badge'] = '#2563eb';
        }

        SeatingClassification::create($validated);

        return redirect()->route('classifications.index')->with('success', 'Klasifikasi berhasil ditambahkan untuk kegiatan tersebut!');
    }

    public function show(SeatingClassification $classification)
    {
        return redirect()->route('classifications.edit', $classification);
    }

    public function edit(SeatingClassification $classification)
    {
        $events = Event::orderBy('event_date', 'desc')->get();

        return view('classifications.edit', compact('classification', 'events'));
    }

    public function update(Request $request, SeatingClassification $classification)
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'color_badge' => 'nullable|string|max:20',
        ]);

        $code = strtoupper(preg_replace('/[^a-zA-Z0-9]/', '', $request->name));
        if (empty($code)) {
            $code = $classification->code;
        }
        $originalCode = $code;
        $count = 1;
        while (SeatingClassification::where('code', $code)->where('event_id', $validated['event_id'])->where('id', '!=', $classification->id)->exists()) {
            $code = $originalCode.$count;
            $count++;
        }

        $validated['code'] = $code;
        $validated['capacity'] = null;

        $classification->update($validated);

        return redirect()->route('classifications.index', ['event_id' => $validated['event_id']])->with('success', 'Klasifikasi berhasil diperbarui!');
    }

    public function destroy(SeatingClassification $classification)
    {
        if ($classification->guests()->count() > 0) {
            return back()->with('error', 'Klasifikasi ini tidak dapat dihapus karena masih digunakan oleh '.$classification->guests()->count().' tamu.');
        }

        $eventId = $classification->event_id;
        $classification->delete();

        return redirect()->route('classifications.index', ['event_id' => $eventId])->with('success', 'Klasifikasi berhasil dihapus.');
    }
}
