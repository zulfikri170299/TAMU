<!DOCTYPE html>
<html xmlns:o="urn:schemas-microsoft-com:office:office"
      xmlns:w="urn:schemas-microsoft-com:office:word"
      xmlns="http://www.w3.org/TR/REC-html40">
<head>
<meta charset="UTF-8">
<title>Laporan Kehadiran Tamu</title>
<!--[if gte mso 9]>
<xml>
  <w:WordDocument>
    <w:View>Print</w:View>
    <w:Zoom>90</w:Zoom>
    <w:DoNotOptimizeForBrowser/>
  </w:WordDocument>
</xml>
<![endif]-->
<style>
/* Ukuran kertas A4 portrait, margin dokumen */
@page WordSection1 {
    size: 21.0cm 29.7cm;
    margin: 2.5cm 2.0cm 2.5cm 2.5cm;
    mso-page-orientation: portrait;
}
div.WordSection1 { page: WordSection1; }
body {
    font-family: Arial, sans-serif;
    font-size: 11pt;
    color: #000;
    margin: 0;
    padding: 0;
}
h1 { font-size: 13pt; font-weight: bold; text-align: center; margin: 0 0 4px 0; text-transform: uppercase; }
h2 { font-size: 11pt; font-weight: bold; text-align: center; margin: 0 0 4px 0; text-transform: uppercase; }
p.sub { font-size: 9pt; text-align: center; margin: 1px 0 6px 0; }
hr.divider { border: 0; border-top: 2px solid #000; margin: 4px 0 10px 0; }

/* Tabel Ringkasan */
table.summary { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
table.summary td { font-size: 10pt; padding: 5px 10px; border: 1px solid #000; text-align: center; }
table.summary td.label { font-weight: bold; background-color: #d1d5db; mso-pattern: auto; }
table.summary td.val { font-weight: bold; font-size: 13pt; }

/* Tabel Data */
table.data { width: 100%; border-collapse: collapse; }
table.data th {
    background-color: #c8c8c8;
    border: 1px solid #000;
    padding: 5px 7px;
    text-align: center;
    font-weight: bold;
    font-size: 10pt;
    mso-pattern: auto;
}
table.data td {
    border: 1px solid #000;
    padding: 4px 6px;
    font-size: 10pt;
    vertical-align: top;
}
table.data tr.even td { background-color: #f3f4f6; mso-pattern: auto; }
.c { text-align: center; }
.u { text-transform: uppercase; }
.b { font-weight: bold; }
.hadir { color: #064e3b; font-weight: bold; }
.absen { color: #7f1d1d; font-weight: bold; }
</style>
</head>
<body>
<div class="WordSection1">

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
        <td class="val" style="color:#000;">{{ $guests->count() }}</td>
        <td class="val" style="color:#064e3b;">{{ $guests->where('attendance_status', 'hadir')->count() }}</td>
        <td class="val" style="color:#7f1d1d;">{{ $guests->where('attendance_status', 'tidak_hadir')->count() }}</td>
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
            <td colspan="6" class="c" style="padding:10px;color:#6b7280;">Tidak ada data tamu.</td>
        </tr>
        @endforelse
    </tbody>
</table>

</div>
</body>
</html>
