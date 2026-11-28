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
h1 {
    font-size: 14pt;
    font-weight: bold;
    text-align: center;
    text-transform: uppercase;
    margin: 0 0 2px 0;
}
h2 {
    font-size: 12pt;
    font-weight: bold;
    text-align: center;
    text-transform: uppercase;
    margin: 0 0 4px 0;
}
p.sub {
    font-size: 10pt;
    text-align: center;
    margin: 2px 0;
}
hr.divider {
    border: 0;
    border-top: 1.5px solid #374151;
    margin: 10px 0 12px 0;
}
.summary {
    margin: 0 0 14px 4px;
    font-size: 11pt;
    line-height: 2.2;
}
.summary p {
    margin: 0;
}
table.data {
    width: 100%;
    border-collapse: collapse;
    font-size: 10pt;
}
table.data th {
    background-color: #bdbdbd;
    border: 1px solid #374151;
    padding: 6px 8px;
    text-align: center;
    font-weight: bold;
    text-transform: uppercase;
    mso-pattern: auto;
}
table.data td {
    border: 1px solid #374151;
    padding: 5px 8px;
    vertical-align: top;
}
table.data td.c { text-align: center; }
table.data td.u { text-transform: uppercase; }
table.data td.b { font-weight: bold; }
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

{{-- Ringkasan plain text seperti contoh --}}
<div class="summary">
    <p>Total Tamu : <strong>{{ $guests->count() }}</strong></p>
    <p>Konfirmasi Hadir : <strong>{{ $guests->where('attendance_status', 'hadir')->count() }}</strong> &bull; Tidak Hadir : <strong>{{ $guests->where('attendance_status', 'tidak_hadir')->count() }}</strong></p>
    <p>Kehadiran Hari H : <strong>{{ $guests->where('attendance_day_h', 'hadir')->count() }}</strong> Hadir</p>
</div>

{{-- Tabel Data --}}
<table class="data">
    <thead>
        <tr>
            <th style="width:25px;">NO</th>
            <th>NAMA</th>
            <th>JABATAN</th>
            <th style="width:50px;">KLASIFIKASI</th>
            <th>INSTANSI</th>
            <th style="width:80px;">KONFIRMASI<br>KEHADIRAN</th>
            <th style="width:75px;">KEHADIRAN<br>HARI H</th>
            <th style="width:75px;">POSISI TEMPAT<br>DUDUK</th>
            <th>KETERANGAN</th>
        </tr>
    </thead>
    <tbody>
        @forelse($guests as $index => $g)
        <tr>
            <td class="c">{{ $index + 1 }}</td>
            <td class="u b">{{ $g->name }}</td>
            <td class="u">{{ $g->position ?: ($g->institution ?: '-') }}</td>
            <td class="c u b">{{ $g->classification ? $g->classification->name : '-' }}</td>
            <td class="u">{{ $g->institution ?? '-' }}</td>
            <td class="c b">{{ $g->attendance_status === 'hadir' ? 'HADIR' : 'TIDAK HADIR' }}</td>
            <td class="c b">{{ ($g->attendance_day_h ?? 'tidak_hadir') === 'hadir' ? 'HADIR' : 'TIDAK HADIR' }}</td>
            <td class="c u b">{{ $g->seat_number ?: '-' }}</td>
            <td>{{ $g->notes ?: '-' }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="9" class="c" style="padding:10px;color:#6b7280;">Tidak ada data tamu.</td>
        </tr>
        @endforelse
    </tbody>
</table>

</div>
</body>
</html>
