<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Guest;
use App\Models\SeatingClassification;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Anggota dan Koordinator langsung diarahkan ke pilihan kegiatan di Data Tamu
        if (auth()->user()->hasRole(['anggota', 'koordinator'])) {
            return redirect()->route('guests.index');
        }

        $events = Event::orderBy('event_date', 'desc')->get();
        $activeEvent = Event::where('is_active', true)->first();
        $eventId = $request->input('event_id', $activeEvent?->id);

        $guestQuery = Guest::query();
        if ($eventId && $eventId !== 'all') {
            $guestQuery->where('event_id', $eventId);
        }

        $totalGuests = (clone $guestQuery)->count();
        $presentGuests = (clone $guestQuery)->where('attendance_status', 'hadir')->count();
        $absentGuests = (clone $guestQuery)->where('attendance_status', 'tidak_hadir')->count();

        $presentPercentage = $totalGuests > 0 ? round(($presentGuests / $totalGuests) * 100, 1) : 0;
        $absentPercentage = $totalGuests > 0 ? round(($absentGuests / $totalGuests) * 100, 1) : 0;

        // Breakdown per Klasifikasi (VIP, TK 1, TK 2, TK 3, TK 4)
        $classifications = SeatingClassification::withCount([
            'guests as total_assigned' => function ($query) use ($eventId) {
                if ($eventId && $eventId !== 'all') {
                    $query->where('event_id', $eventId);
                }
            },
            'guests as hadir_count' => function ($query) use ($eventId) {
                $query->where('attendance_status', 'hadir');
                if ($eventId && $eventId !== 'all') {
                    $query->where('event_id', $eventId);
                }
            },
            'guests as tidak_hadir_count' => function ($query) use ($eventId) {
                $query->where('attendance_status', 'tidak_hadir');
                if ($eventId && $eventId !== 'all') {
                    $query->where('event_id', $eventId);
                }
            },
        ])->get();

        // Aktivitas Presensi Terakhir
        $recentCheckInsQuery = Guest::with(['event', 'classification', 'checkedInByUser'])
            ->whereNotNull('check_in_time');

        if ($eventId && $eventId !== 'all') {
            $recentCheckInsQuery->where('event_id', $eventId);
        }

        $recentCheckIns = $recentCheckInsQuery->orderBy('check_in_time', 'desc')
            ->limit(10)
            ->get();

        $currentEvent = $eventId && $eventId !== 'all' ? Event::find($eventId) : null;

        return view('dashboard.index', compact(
            'totalGuests',
            'presentGuests',
            'absentGuests',
            'presentPercentage',
            'absentPercentage',
            'classifications',
            'recentCheckIns',
            'events',
            'eventId',
            'currentEvent'
        ));
    }
}
