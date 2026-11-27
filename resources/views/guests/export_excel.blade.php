<?xml version="1.0" encoding="UTF-8"?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
    <style type="text/css">
        body { font-family: Arial, sans-serif; font-size: 11pt; margin: 0; padding: 0; }
        h1 { font-size: 14pt; font-weight: bold; text-align: center; margin-bottom: 2px; }
        h2 { font-size: 12pt; font-weight: bold; text-align: center; margin-bottom: 2px; }
        p.sub { font-size: 9pt; text-align: center; margin-top: 2px; margin-bottom: 10px; }
        .summary-table { width: 100%; margin-bottom: 12px; border-collapse: collapse; }
        .summary-table td { font-size: 10pt; padding: 6px 10px; border: 1px solid #94a3b8; text-align: center; }
        .summary-table .label { font-weight: bold; background-color: #f1f5f9; }
        .summary-table .val-total { font-weight: bold; font-size: 14pt; color: #1e293b; }
        .summary-table .val-hadir { font-weight: bold; font-size: 14pt; color: #047857; }
        .summary-table .val-absen { font-weight: bold; font-size: 14pt; color: #be123c; }
        table.data { width: 100%; border-collapse: collapse; font-size: 10pt; }
        table.data th { background-color: #e2e8f0; border: 1px solid #64748b; padding: 6px 8px; text-align: center; font-weight: bold; }
        table.data td { border: 1px solid #94a3b8; padding: 5px 8px; vertical-align: top; }
        table.data tr:nth-child(even) td { background-color: #f8fafc; }
        .status-hadir { color: #047857; font-weight: bold; }
        .status-absen { color: #be123c; font-weight: bold; }
        .text-center { text-align: center; }
        .text-upper { text-transform: uppercase; }
        hr.header-line { border: none; border-top: 2px solid #1e293b; margin-bottom: 10px; }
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
    <hr class="header-line"/>

    {{-- Ringkasan --}}
    <table class="summary-table">
        <tr>
            <td class="label">Total Tamu</td>
            <td class="label">Hadir</td>
            <td class="label">Tidak Hadir</td>
        </tr>
        <tr>
            <td class="val-total">{{ $guests->count() }}</td>
            <td class="val-hadir">{{ $guests->where('attendance_status', 'hadir')->count() }}</td>
            <td class="val-absen">{{ $guests->where('attendance_status', 'tidak_hadir')->count() }}</td>
        </tr>
    </table>

    {{-- Tabel Data --}}
    <table class="data">
        <thead>
            <tr>
                <th style="width: 35px;">NO</th>
                <th>NAMA</th>
                <th>JABATAN / INSTANSI</th>
                <th style="width: 80px;">KLASIFIKASI</th>
                <th style="width: 100px;">STATUS KEHADIRAN</th>
                <th>KETERANGAN</th>
            </tr>
        </thead>
        <tbody>
            @forelse($guests as $index => $g)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-upper" style="font-weight: bold;">{{ $g->name }}</td>
                    <td class="text-upper">{{ $g->institution ?? '-' }}</td>
                    <td class="text-center text-upper" style="font-weight: bold;">{{ $g->classification ? $g->classification->name : '-' }}</td>
                    <td class="text-center {{ $g->attendance_status === 'hadir' ? 'status-hadir' : 'status-absen' }}">
                        {{ $g->attendance_status === 'hadir' ? 'HADIR' : 'TIDAK HADIR' }}
                    </td>
                    <td>{{ $g->notes ?: '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center" style="padding: 12px; color: #94a3b8;">Tidak ada data tamu yang sesuai kriteria.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
