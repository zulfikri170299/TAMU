<?xml version="1.0" encoding="UTF-8"?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xmlns:w="urn:schemas-microsoft-com:office:word">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
    <title>Laporan Kehadiran Tamu</title>
    <!--[if gte mso 9]>
    <xml>
        <w:WordDocument>
            <w:View>Print</w:View>
            <w:Zoom>100</w:Zoom>
            <w:DoNotOptimizeForBrowser/>
        </w:WordDocument>
    </xml>
    <![endif]-->
    <style type="text/css">
        @page Section1 {
            size: 21cm 29.7cm;
            margin: 2.5cm 2cm 2.5cm 3cm;
            mso-page-orientation: portrait;
        }
        div.Section1 { page: Section1; }
        body { font-family: Times New Roman, serif; font-size: 12pt; margin: 0; padding: 0; color: #000; }
        h1 { font-size: 14pt; font-weight: bold; text-align: center; margin: 0 0 4px 0; text-transform: uppercase; }
        h2 { font-size: 12pt; font-weight: bold; text-align: center; margin: 0 0 4px 0; text-transform: uppercase; }
        p.sub { font-size: 10pt; text-align: center; margin: 2px 0 8px 0; }
        .summary-table { width: 100%; margin-bottom: 14px; border-collapse: collapse; }
        .summary-table td { font-size: 11pt; padding: 6px 10px; border: 1px solid #000; text-align: center; }
        .summary-table .label { font-weight: bold; background-color: #e2e8f0; }
        .summary-table .val { font-weight: bold; font-size: 14pt; }
        table.data { width: 100%; border-collapse: collapse; font-size: 10pt; }
        table.data th { background-color: #d1d5db; border: 1px solid #000; padding: 6px 8px; text-align: center; font-weight: bold; font-size: 10pt; }
        table.data td { border: 1px solid #000; padding: 5px 8px; vertical-align: top; }
        table.data tr:nth-child(even) td { background-color: #f9fafb; }
        .text-center { text-align: center; }
        .text-upper { text-transform: uppercase; }
        .bold { font-weight: bold; }
        .status-hadir { color: #064e3b; font-weight: bold; }
        .status-absen { color: #7f1d1d; font-weight: bold; }
        hr.header-line { border: none; border-top: 2px solid #000; margin: 6px 0 12px 0; }
    </style>
</head>
<body>
<div class="Section1">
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
            <td class="val">{{ $guests->count() }}</td>
            <td class="val" style="color: #064e3b;">{{ $guests->where('attendance_status', 'hadir')->count() }}</td>
            <td class="val" style="color: #7f1d1d;">{{ $guests->where('attendance_status', 'tidak_hadir')->count() }}</td>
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
                <th style="width: 110px;">STATUS KEHADIRAN</th>
                <th>KETERANGAN</th>
            </tr>
        </thead>
        <tbody>
            @forelse($guests as $index => $g)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-upper bold">{{ $g->name }}</td>
                    <td class="text-upper">{{ $g->institution ?? '-' }}</td>
                    <td class="text-center text-upper bold">{{ $g->classification ? $g->classification->name : '-' }}</td>
                    <td class="text-center {{ $g->attendance_status === 'hadir' ? 'status-hadir' : 'status-absen' }}">
                        {{ $g->attendance_status === 'hadir' ? 'HADIR' : 'TIDAK HADIR' }}
                    </td>
                    <td>{{ $g->notes ?: '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center" style="padding: 14px; color: #6b7280;">Tidak ada data tamu yang sesuai kriteria.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</body>
</html>
