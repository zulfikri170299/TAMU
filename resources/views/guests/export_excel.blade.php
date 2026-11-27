<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
body { font-family: Arial, sans-serif; font-size: 10pt; }
h1 { font-size: 13pt; font-weight: bold; text-align: center; margin: 0 0 3px 0; text-transform: uppercase; }
h2 { font-size: 11pt; font-weight: bold; text-align: center; margin: 0 0 3px 0; text-transform: uppercase; }
p.sub { font-size: 9pt; text-align: center; margin: 1px 0 8px 0; }
hr.divider { border: 0; border-top: 2px solid #1e293b; margin: 4px 0 10px 0; }
table { width: 100%; border-collapse: collapse; }
table.summary { margin-bottom: 12px; }
table.summary td { font-size: 10pt; padding: 5px 10px; border: 1px solid #94a3b8; text-align: center; }
table.summary td.label { font-weight: bold; background-color: #e2e8f0; }
table.summary td.val { font-weight: bold; font-size: 13pt; }
table.data th {
    background-color: #cbd5e1;
    border: 1px solid #475569;
    padding: 5px 7px;
    text-align: center;
    font-weight: bold;
    font-size: 10pt;
    mso-pattern: auto;
}
table.data td { border: 1px solid #94a3b8; padding: 4px 7px; vertical-align: top; font-size: 10pt; }
table.data tr.even td { background-color: #f8fafc; mso-pattern: auto; }
.c { text-align: center; }
.u { text-transform: uppercase; }
.b { font-weight: bold; }
.hadir { color: #047857; font-weight: bold; }
.absen { color: #be123c; font-weight: bold; }
</style>
</head>
<body>
<h1>LAPORAN DAFTAR PRESENSI TAMU</h1>
<h2>{{ $selectedEvent ? strtoupper($selectedEvent->title) : 'SELURUH KEGIATAN ACARA' }}</h2>
@if($selectedEvent && ($selectedEvent->location || $selectedEvent->event_date))
<p class="sub">
    @if($selectedEvent->location)Tempat: {{ $selectedEvent->location }}@endif
    @if($selectedEvent->location && $selectedEvent->event_date) &bull; @endif
    @if($selectedEvent->event_date)Tanggal: {{ $selectedEvent->event_date->isoFormat('D MMMM Y') }}@endif
</p>
@endif
<p class="sub">
    Klasifikasi: <strong>{{ $selectedClassification ? $selectedClassification->name : 'Semua Klasifikasi' }}</strong>
    &bull; Filter Status: <strong>{{ $status ? strtoupper(str_replace('_', ' ', $status)) : 'Semua Status' }}</strong>
    &bull; Tanggal Cetak: {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y, H:i') }} WIB
</p>
<hr class="divider">

{{-- Ringkasan --}}
<table class="summary">
    <tr>
        <td class="label">Total Tamu</td>
        <td class="label">Hadir</td>
        <td class="label">Tidak Hadir</td>
    </tr>
    <tr>
        <td class="val" style="color:#1e293b;">{{ $guests->count() }}</td>
        <td class="val" style="color:#047857;">{{ $guests->where('attendance_status', 'hadir')->count() }}</td>
        <td class="val" style="color:#be123c;">{{ $guests->where('attendance_status', 'tidak_hadir')->count() }}</td>
    </tr>
</table>

{{-- Tabel Data --}}
<table class="data">
    <thead>
        <tr>
            <th style="width:30px;">NO</th>
            <th style="width:22%;">NAMA</th>
            <th style="width:22%;">JABATAN</th>
            <th style="width:12%;">KLASIFIKASI</th>
            <th style="width:14%;">STATUS KEHADIRAN</th>
            <th>KETERANGAN</th>
        </tr>
    </thead>
    <tbody>
        @forelse($guests as $index => $g)
        <tr class="{{ $loop->even ? 'even' : '' }}">
            <td class="c">{{ $index + 1 }}</td>
            <td class="u b">{{ $g->name }}</td>
            <td class="u">{{ $g->institution ?? '-' }}</td>
            <td class="c u b">{{ $g->classification ? $g->classification->name : '-' }}</td>
            <td class="c {{ $g->attendance_status === 'hadir' ? 'hadir' : 'absen' }}">
                {{ $g->attendance_status === 'hadir' ? 'HADIR' : 'TIDAK HADIR' }}
            </td>
            <td>{{ $g->notes ?: '-' }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="c" style="padding:10px;color:#94a3b8;">Tidak ada data tamu.</td>
        </tr>
        @endforelse
    </tbody>
</table>
</body>
</html>
