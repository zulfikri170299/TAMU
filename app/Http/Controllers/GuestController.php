<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Guest;
use App\Models\SeatingClassification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GuestController extends Controller
{
    public function index(Request $request)
    {
        $events = Event::withCount([
            'guests as total_guests',
            'guests as present_guests' => function ($query) {
                $query->where('attendance_status', 'hadir');
            },
            'guests as absent_guests' => function ($query) {
                $query->where('attendance_status', 'tidak_hadir');
            },
        ])->orderByDesc('created_at')->get();

        $eventId = $request->input('event_id');
        $currentEvent = $eventId ? Event::find($eventId) : null;

        if (! $currentEvent) {
            return view('guests.index', [
                'events' => $events,
                'eventId' => null,
                'currentEvent' => null,
                'guests' => collect(),
                'classifications' => collect(),
            ]);
        }

        $query = Guest::with(['event', 'classification'])
            ->where('event_id', $currentEvent->id);

        // Search
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('guest_code', 'like', "%{$search}%")
                    ->orWhere('institution', 'like', "%{$search}%")
                    ->orWhere('notes', 'like', "%{$search}%")
                    ->orWhere('seat_number', 'like', "%{$search}%");
            });
        }

        // Filter Classification
        if ($classId = $request->input('classification_id')) {
            $query->where('seating_classification_id', $classId);
        }

        // Filter Attendance Status
        if ($status = $request->input('status')) {
            $query->where('attendance_status', $status);
        }

        $guests = $query->orderBy('seating_classification_id', 'asc')->orderBy('name', 'asc')->paginate(15)->withQueryString();
        $classifications = SeatingClassification::where('event_id', $currentEvent->id)->orderBy('id', 'asc')->get();
        if ($classifications->isEmpty()) {
            $classifications = SeatingClassification::orderBy('id', 'asc')->get();
        }

        return view('guests.index', compact('guests', 'classifications', 'events', 'eventId', 'currentEvent'));
    }

    public function create(Request $request)
    {
        $events = Event::orderBy('event_date', 'desc')->get();

        if ($events->isEmpty()) {
            return redirect()->route('events.create')->with('error', 'Silakan buat Nama Kegiatan terlebih dahulu sebelum menambahkan data tamu.');
        }

        $activeEvent = Event::where('is_active', true)->first() ?? $events->first();
        $selectedEventId = $request->input('event_id', $activeEvent->id);

        $classifications = SeatingClassification::where('event_id', $selectedEventId)->orderBy('id', 'asc')->get();
        if ($classifications->isEmpty()) {
            $classifications = SeatingClassification::orderBy('id', 'asc')->get();
        }

        return view('guests.create', compact('classifications', 'events', 'selectedEventId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:25',
            'institution' => 'nullable|string|max:255',
            'seating_classification_id' => 'nullable|exists:seating_classifications,id',
            'seat_number' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ]);

        $lastGuest = Guest::latest('id')->first();
        $nextNumber = $lastGuest ? ($lastGuest->id + 1) : 1;
        $validated['guest_code'] = $request->input('guest_code') ?: ('TMU-'.str_pad($nextNumber, 4, '0', STR_PAD_LEFT));
        $validated['attendance_status'] = 'tidak_hadir';

        Guest::create($validated);

        return redirect()->route('guests.index', ['event_id' => $validated['event_id']])->with('success', 'Data tamu berhasil ditambahkan ke kegiatan tersebut!');
    }

    public function show(Guest $guest)
    {
        $guest->load(['event', 'classification', 'checkedInByUser']);

        return view('guests.show', compact('guest'));
    }

    public function edit(Guest $guest)
    {
        $events = Event::orderBy('event_date', 'desc')->get();
        $classifications = SeatingClassification::where('event_id', $guest->event_id)->orderBy('id', 'asc')->get();
        if ($classifications->isEmpty()) {
            $classifications = SeatingClassification::orderBy('id', 'asc')->get();
        }

        return view('guests.edit', compact('guest', 'classifications', 'events'));
    }

    public function update(Request $request, Guest $guest)
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:25',
            'institution' => 'nullable|string|max:255',
            'seating_classification_id' => 'nullable|exists:seating_classifications,id',
            'seat_number' => 'nullable|string|max:50',
            'attendance_status' => 'required|in:hadir,tidak_hadir',
            'notes' => 'nullable|string',
        ]);

        if ($validated['attendance_status'] === 'hadir' && $guest->attendance_status !== 'hadir') {
            $validated['check_in_time'] = now();
            $validated['check_in_by'] = auth()->id();
        } elseif ($validated['attendance_status'] !== 'hadir') {
            $validated['check_in_time'] = null;
            $validated['check_in_by'] = null;
        }

        $guest->update($validated);

        return redirect()->route('guests.index', ['event_id' => $validated['event_id']])->with('success', 'Data tamu berhasil diperbarui!');
    }

    public function destroy(Guest $guest)
    {
        $eventId = $guest->event_id;
        $guest->delete();

        return redirect()->route('guests.index', ['event_id' => $eventId])->with('success', 'Data tamu berhasil dihapus.');
    }

    public function printBadge(Guest $guest)
    {
        $guest->load(['event', 'classification']);

        return view('guests.print_badge', compact('guest'));
    }

    public function markStatus(Request $request, Guest $guest)
    {
        $request->validate([
            'status' => 'required|in:hadir,tidak_hadir',
        ]);

        $status = $request->input('status');

        if ($status === 'hadir') {
            $guest->attendance_status = 'hadir';
            $guest->check_in_time = now();
            $guest->check_in_by = auth()->id();
        } else {
            $guest->attendance_status = 'tidak_hadir';
            $guest->check_in_time = null;
            $guest->check_in_by = auth()->id();
        }

        $guest->save();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Status kehadiran tamu {$guest->name} berhasil diubah menjadi: ".ucfirst(str_replace('_', ' ', $guest->attendance_status)),
                'guest' => [
                    'id' => $guest->id,
                    'status' => $guest->attendance_status,
                    'badge' => $guest->attendance_badge,
                ],
            ]);
        }

        return back()->with('success', "Status kehadiran tamu {$guest->name} diubah menjadi: ".ucfirst(str_replace('_', ' ', $guest->attendance_status)));
    }

    public function printReport(Request $request)
    {
        $events = Event::orderBy('event_date', 'desc')->get();
        $activeEvent = Event::where('is_active', true)->first();
        $eventId = $request->input('event_id', $activeEvent?->id);

        $query = Guest::with(['event', 'classification', 'checkedInByUser']);

        if ($eventId && $eventId !== 'all') {
            $query->where('event_id', $eventId);
        }

        if ($classId = $request->input('classification_id')) {
            $query->where('seating_classification_id', $classId);
        }

        if ($status = $request->input('status')) {
            $query->where('attendance_status', $status);
        }

        $guests = $query->orderBy('seating_classification_id', 'asc')->orderBy('name', 'asc')->get();
        $classifications = ($eventId && $eventId !== 'all')
            ? SeatingClassification::where('event_id', $eventId)->orderBy('id', 'asc')->get()
            : SeatingClassification::orderBy('id', 'asc')->get();

        $selectedClassification = $classId ? SeatingClassification::find($classId) : null;
        $selectedEvent = $eventId && $eventId !== 'all' ? Event::find($eventId) : null;

        return view('guests.print_report', compact('guests', 'classifications', 'selectedClassification', 'status', 'events', 'selectedEvent'));
    }

    private function buildExportQuery(Request $request): array
    {
        $events = Event::orderBy('event_date', 'desc')->get();
        $activeEvent = Event::where('is_active', true)->first();
        $eventId = $request->input('event_id', $activeEvent?->id);
        $classId = $request->input('classification_id');
        $status = $request->input('status');

        $query = Guest::with(['event', 'classification']);

        if ($eventId && $eventId !== 'all') {
            $query->where('event_id', $eventId);
        }

        if ($classId) {
            $query->where('seating_classification_id', $classId);
        }

        if ($status) {
            $query->where('attendance_status', $status);
        }

        $guests = $query->orderBy('seating_classification_id', 'asc')->orderBy('name', 'asc')->get();
        $selectedClassification = $classId ? SeatingClassification::find($classId) : null;
        $selectedEvent = $eventId && $eventId !== 'all' ? Event::find($eventId) : null;

        return compact('guests', 'selectedClassification', 'selectedEvent', 'status', 'eventId', 'events');
    }

    public function exportExcel(Request $request)
    {
        $data = $this->buildExportQuery($request);
        $guests = $data['guests'];
        $selectedEvent = $data['selectedEvent'];
        $selectedClassification = $data['selectedClassification'];
        $status = $data['status'];

        $eventTitle = $selectedEvent ? $selectedEvent->title : 'Seluruh Kegiatan';
        $slug = Str::slug($eventTitle, '_');
        $filename = "Laporan_Kehadiran_Tamu_{$slug}.xls";

        $html = view('guests.export_excel', compact('guests', 'selectedEvent', 'selectedClassification', 'status'))->render();

        return response($html)
            ->header('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"")
            ->header('Cache-Control', 'max-age=0')
            ->header('Pragma', 'public');
    }

    public function exportWord(Request $request)
    {
        $data = $this->buildExportQuery($request);
        $guests = $data['guests'];
        $selectedEvent = $data['selectedEvent'];
        $selectedClassification = $data['selectedClassification'];
        $status = $data['status'];

        $eventTitle = $selectedEvent ? $selectedEvent->title : 'Seluruh Kegiatan';
        $slug = Str::slug($eventTitle, '_');
        $filename = "Laporan_Kehadiran_Tamu_{$slug}.doc";

        $html = view('guests.export_word', compact('guests', 'selectedEvent', 'selectedClassification', 'status'))->render();

        return response($html)
            ->header('Content-Type', 'application/msword; charset=utf-8')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"")
            ->header('Cache-Control', 'max-age=0')
            ->header('Pragma', 'public');
    }

    public function downloadTemplate(Request $request)
    {
        $filename = 'Template_Import_Tamu.xls';
        $html = view('guests.template_excel')->render();

        return response($html)
            ->header('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"")
            ->header('Cache-Control', 'max-age=0')
            ->header('Pragma', 'public');
    }

    public function importExcel(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'file' => 'required|file|max:5120',
        ], [
            'event_id.required' => 'Pilih kegiatan terlebih dahulu.',
            'file.required' => 'File Excel (.xls / .csv) wajib diunggah.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        $event = Event::findOrFail($request->input('event_id'));
        $uploadedFile = $request->file('file');
        $filePath = $uploadedFile->getRealPath();
        $fileContent = file_get_contents($filePath);

        $classifications = SeatingClassification::where('event_id', $event->id)->get();
        if ($classifications->isEmpty()) {
            $classifications = SeatingClassification::all();
        }

        $rows = [];

        // Deteksi format HTML Table (.xls) atau CSV
        if (str_contains($fileContent, '<table') || str_contains($fileContent, '<tr') || str_contains($fileContent, '<TR')) {
            $dom = new \DOMDocument;
            @$dom->loadHTML('<?xml encoding="utf-8" ?>'.$fileContent);
            $trList = $dom->getElementsByTagName('tr');

            foreach ($trList as $tr) {
                $row = [];
                $cells = $tr->childNodes;
                foreach ($cells as $cell) {
                    if (in_array(strtolower($cell->nodeName), ['td', 'th'], true)) {
                        $row[] = trim($cell->textContent);
                    }
                }
                if (! empty(array_filter($row, fn ($v) => trim((string) $v) !== ''))) {
                    $rows[] = $row;
                }
            }
        } else {
            // Format CSV / text biasa
            $firstLine = '';
            if ($handle = fopen($filePath, 'r')) {
                $firstLine = fgets($handle);
                fclose($handle);
            }

            $delimiter = ';';
            if (substr_count($firstLine, ',') > substr_count($firstLine, ';')) {
                $delimiter = ',';
            }

            if (($handle = fopen($filePath, 'r')) !== false) {
                $bom = fread($handle, 3);
                if ($bom !== "\xEF\xBB\xBF") {
                    rewind($handle);
                }

                while (($data = fgetcsv($handle, 2000, $delimiter)) !== false) {
                    if (! empty(array_filter($data, fn ($v) => trim((string) $v) !== ''))) {
                        $rows[] = array_map(fn ($v) => trim((string) $v), $data);
                    }
                }
                fclose($handle);
            }
        }

        if (empty($rows)) {
            return redirect()->route('guests.index', ['event_id' => $event->id])
                ->with('error', 'File kosong atau format data tidak dapat dibaca.');
        }

        $header = null;
        $nameIdx = 0;
        $institutionIdx = 1;
        $classIdx = 2;
        $statusIdx = 3;
        $notesIdx = 4;
        $importedCount = 0;

        foreach ($rows as $rowIndex => $data) {
            if ($header === null) {
                $header = array_map(fn ($col) => strtoupper(trim((string) $col)), $data);

                foreach ($header as $idx => $colName) {
                    if (str_contains($colName, 'NAMA')) {
                        $nameIdx = $idx;
                    } elseif (str_contains($colName, 'JABATAN') || str_contains($colName, 'INSTANSI')) {
                        $institutionIdx = $idx;
                    } elseif (str_contains($colName, 'KLASIFIKASI')) {
                        $classIdx = $idx;
                    } elseif (str_contains($colName, 'STATUS') || str_contains($colName, 'KEHADIRAN')) {
                        $statusIdx = $idx;
                    } elseif (str_contains($colName, 'KETERANGAN') || str_contains($colName, 'CATATAN')) {
                        $notesIdx = $idx;
                    }
                }

                continue;
            }

            $name = trim((string) ($data[$nameIdx] ?? ''));
            if ($name === '' || strcasecmp($name, 'NAMA') === 0) {
                continue;
            }

            $institution = isset($data[$institutionIdx]) ? trim((string) $data[$institutionIdx]) : null;
            $className = isset($data[$classIdx]) ? trim((string) $data[$classIdx]) : '';
            $rawStatus = isset($data[$statusIdx]) ? strtolower(trim((string) $data[$statusIdx])) : 'tidak_hadir';
            $notes = isset($data[$notesIdx]) ? trim((string) $data[$notesIdx]) : null;

            $attendanceStatus = in_array($rawStatus, ['hadir', '1', 'yes', 'y', 'h', 'true'], true) ? 'hadir' : 'tidak_hadir';

            $matchedClass = null;
            if ($className !== '') {
                $matchedClass = $classifications->first(function ($c) use ($className) {
                    return strcasecmp($c->name, $className) === 0;
                });
            }

            $lastGuest = Guest::latest('id')->first();
            $nextNumber = $lastGuest ? ($lastGuest->id + 1) : ($importedCount + 1);
            $guestCode = 'TMU-'.str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            Guest::create([
                'event_id' => $event->id,
                'guest_code' => $guestCode,
                'name' => $name,
                'institution' => $institution ?: null,
                'seating_classification_id' => $matchedClass?->id,
                'attendance_status' => $attendanceStatus,
                'notes' => $notes ?: null,
            ]);

            $importedCount++;
        }

        if ($importedCount === 0) {
            return redirect()->route('guests.index', ['event_id' => $event->id])
                ->with('error', 'Tidak ada data tamu yang valid ditemukan dalam file. Pastikan mengikuti format template.');
        }

        return redirect()->route('guests.index', ['event_id' => $event->id])
            ->with('success', "Berhasil mengimport {$importedCount} data tamu ke kegiatan \"{$event->title}\"!");
    }
}
