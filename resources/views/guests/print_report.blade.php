<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Rekapitulasi Kehadiran Tamu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        /* Hapus header/footer bawaan browser (tanggal, judul, URL) saat cetak */
        @page {
            size: A4 portrait;
            /* margin: 0 menghilangkan area header & footer browser */
            margin: 0;
        }

        @media print {
            html {
                width: 210mm !important;
                background: white !important;
            }
            body {
                width: 210mm !important;
                background: white !important;
                /* Ganti margin @page dengan padding di body supaya konten tetap rapi */
                padding: 10mm 12mm !important;
                margin: 0 !important;
                font-family: Arial, sans-serif !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .no-print {
                display: none !important;
            }
            .printable-sheet {
                width: 100% !important;
                max-width: 100% !important;
                box-shadow: none !important;
                border: none !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            table {
                width: 100% !important;
                border-collapse: collapse !important;
                font-size: 11px !important;
            }
            th, td {
                border: 1px solid #64748b !important;
                padding: 5px 7px !important;
            }
            th {
                background-color: #f1f5f9 !important;
                text-align: center !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body class="bg-slate-100 min-h-screen p-3 sm:p-6 text-slate-800">

    <!-- Top Action Bar Responsif -->
    <div class="max-w-4xl mx-auto mb-4 no-print bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200 shadow-sm">
        <!-- Baris 1: Judul & Deskripsi -->
        <div class="flex items-start justify-between gap-2 mb-3">
            <div>
                <h2 class="font-bold text-slate-800 text-sm flex items-center gap-1.5">
                    <i class="bi bi-printer text-blue-600"></i>
                    <span>Cetak / Export Laporan Kehadiran Tamu</span>
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Pilih format ekspor yang sesuai kebutuhan Anda.</p>
            </div>

            <!-- Tombol Tutup / Kembali -->
            <button type="button" onclick="handleClose()" class="shrink-0 px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs rounded-xl transition flex items-center gap-1" title="Tutup / Kembali">
                <i class="bi bi-x-lg text-xs"></i>
                <span class="hidden sm:inline">Tutup</span>
            </button>
        </div>

        <!-- Baris 2: Selector Kegiatan + 3 Tombol Ekspor -->
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
            <!-- Selector Event -->
            <form method="GET" action="{{ route('guests.report') }}" class="w-full sm:w-auto sm:mr-1">
                <input type="hidden" name="classification_id" value="{{ request('classification_id') }}">
                <input type="hidden" name="status" value="{{ request('status') }}">
                <select name="event_id" onchange="this.form.submit()" class="w-full sm:w-auto px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs font-bold text-slate-700">
                    <option value="all" {{ request('event_id') === 'all' ? 'selected' : '' }}>Semua Kegiatan</option>
                    @foreach($events as $ev)
                        <option value="{{ $ev->id }}" {{ ($selectedEvent?->id ?? '') == $ev->id ? 'selected' : '' }}>{{ $ev->title }}</option>
                    @endforeach
                </select>
            </form>

            <!-- 3 Tombol Format -->
            <div class="flex items-center gap-2 flex-wrap sm:flex-nowrap">
                <!-- Tombol PDF / Print -->
                <button onclick="window.print()"
                        class="flex-1 sm:flex-none min-w-[90px] px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center justify-center gap-1.5"
                        title="Cetak atau simpan sebagai PDF (A4)">
                    <i class="bi bi-filetype-pdf text-sm"></i>
                    <span>PDF / Print</span>
                </button>

                <!-- Tombol Excel -->
                <a href="{{ route('guests.export.excel', request()->all()) }}"
                   class="flex-1 sm:flex-none min-w-[90px] px-3 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center justify-center gap-1.5"
                   title="Download sebagai file Excel (.xls)">
                    <i class="bi bi-filetype-xls text-sm"></i>
                    <span>Excel (.xls)</span>
                </a>

                <!-- Tombol Word -->
                <a href="{{ route('guests.export.word', request()->all()) }}"
                   class="flex-1 sm:flex-none min-w-[90px] px-3 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center justify-center gap-1.5"
                   title="Download sebagai file Word (.doc)">
                    <i class="bi bi-filetype-doc text-sm"></i>
                    <span>Word (.doc)</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Printable Paper Sheet (Desain Pas Kertas A4) -->
    <div class="printable-sheet max-w-4xl mx-auto bg-white p-5 sm:p-10 rounded-2xl shadow-sm border border-slate-200 overflow-x-auto">
        
        <!-- Header Laporan (Garis di bawah mengikuti panjang teks judul) -->
        <div class="mb-5 text-center">
            <h1 class="text-lg sm:text-xl font-black uppercase tracking-tight text-slate-900 leading-snug inline-block border-b-2 border-slate-900 pb-2">
                LAPORAN DAFTAR KEHADIRAN TAMU
            </h1>
        </div>

        <!-- Ringkasan Rekapan (Total Tamu | Konfirmasi Kehadiran | Kehadiran Hari H — dalam 1 baris masing-masing) -->
        <div class="mb-4 space-y-2">
            {{-- Baris 1: Total Tamu --}}
            <div class="flex items-center gap-3 p-2 bg-slate-50 border border-slate-200 rounded-lg text-xs">
                <span class="font-bold text-slate-700 uppercase tracking-wide whitespace-nowrap w-36 shrink-0">Total Tamu</span>
                <span class="font-black text-slate-900 text-base">{{ $guests->count() }}</span>
                <span class="text-slate-400 text-[11px]">orang terdaftar</span>
            </div>

            {{-- Baris 2: Konfirmasi Kehadiran (Hadir & Tidak Hadir dalam 1 form/baris) --}}
            <div class="flex items-center gap-3 p-2 bg-blue-50 border border-blue-200 rounded-lg text-xs">
                <span class="font-bold text-blue-800 uppercase tracking-wide whitespace-nowrap w-36 shrink-0">Konfirmasi Kehadiran</span>
                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 bg-emerald-100 border border-emerald-300 rounded text-emerald-800 font-bold text-[11px]">
                    <span>Hadir:</span>
                    <span class="font-black text-sm">{{ $guests->where('attendance_status', 'hadir')->count() }}</span>
                </span>
                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 bg-rose-100 border border-rose-300 rounded text-rose-800 font-bold text-[11px]">
                    <span>Tidak Hadir:</span>
                    <span class="font-black text-sm">{{ $guests->where('attendance_status', 'tidak_hadir')->count() }}</span>
                </span>
            </div>

            {{-- Baris 3: Kehadiran Hari H (Hadir & Tidak Hadir dalam 1 form/baris) --}}
            <div class="flex items-center gap-3 p-2 bg-indigo-50 border border-indigo-200 rounded-lg text-xs">
                <span class="font-bold text-indigo-800 uppercase tracking-wide whitespace-nowrap w-36 shrink-0">Kehadiran Hari H</span>
                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 bg-emerald-100 border border-emerald-300 rounded text-emerald-800 font-bold text-[11px]">
                    <span>Hadir:</span>
                    <span class="font-black text-sm">{{ $guests->where('attendance_day_h', 'hadir')->count() }}</span>
                </span>
                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 bg-rose-100 border border-rose-300 rounded text-rose-800 font-bold text-[11px]">
                    <span>Tidak Hadir:</span>
                    <span class="font-black text-sm">{{ $guests->where('attendance_day_h', 'tidak_hadir')->count() }}</span>
                </span>
            </div>
        </div>

        <!-- Table Data (Rata Tengah pada Header) -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-800 border-collapse border border-slate-400">
                <thead class="bg-slate-100 text-slate-900 uppercase font-black text-[10px]">
                    <tr>
                        <th class="p-1.5 border border-slate-400 text-center w-8 font-black">NO</th>
                        <th class="p-1.5 border border-slate-400 font-black">NAMA</th>
                        <th class="p-1.5 border border-slate-400 font-black">JABATAN</th>
                        <th class="p-1.5 border border-slate-400 text-center w-20 font-black">KLASIFIKASI</th>
                        <th class="p-1.5 border border-slate-400 font-black">INSTANSI</th>
                        <th class="p-1.5 border border-slate-400 text-center w-24 font-black">KONFIRMASI KEHADIRAN</th>
                        <th class="p-1.5 border border-slate-400 text-center w-24 font-black">KEHADIRAN HARI H</th>
                        <th class="p-1.5 border border-slate-400 text-center w-24 font-black">POSISI TEMPAT DUDUK</th>
                        <th class="p-1.5 border border-slate-400 font-black">KETERANGAN</th>
                    </tr>
                </thead>
                <tbody class="text-[11px]">
                    @forelse($guests as $index => $g)
                        <tr class="{{ $loop->even ? 'bg-slate-50/50' : 'bg-white' }}">
                            <td class="p-1.5 border border-slate-400 text-center font-bold">{{ $index + 1 }}</td>
                            <td class="p-1.5 border border-slate-400 font-bold uppercase text-slate-900">{{ $g->name }}</td>
                            <td class="p-1.5 border border-slate-400 uppercase text-slate-800">{{ $g->position ?: ($g->institution ?: '-') }}</td>
                            <td class="p-1.5 border border-slate-400 text-center font-bold uppercase text-slate-900">
                                {{ $g->classification ? $g->classification->name : '-' }}
                            </td>
                            <td class="p-1.5 border border-slate-400 uppercase text-slate-800">{{ $g->institution ?? '-' }}</td>
                            <td class="p-1.5 border border-slate-400 text-center font-bold uppercase">
                                @if($g->attendance_status === 'hadir')
                                    <span class="text-emerald-700 font-black">HADIR</span>
                                @else
                                    <span class="text-rose-700 font-black">TIDAK HADIR</span>
                                @endif
                            </td>
                            <td class="p-1.5 border border-slate-400 text-center font-bold uppercase">
                                @if(($g->attendance_day_h ?? 'tidak_hadir') === 'hadir')
                                    <span class="text-emerald-700 font-black">HADIR</span>
                                @else
                                    <span class="text-rose-700 font-black">TIDAK HADIR</span>
                                @endif
                            </td>
                            <td class="p-1.5 border border-slate-400 text-center font-bold uppercase text-slate-900">
                                {{ $g->seat_number ?: '-' }}
                            </td>
                            <td class="p-1.5 border border-slate-400 text-slate-700">
                                {{ $g->notes ?: '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="p-6 text-center text-slate-400 border border-slate-400">Tidak ada data tamu yang sesuai kriteria.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    <script>
        function handleClose() {
            // Coba window.close() terlebih dahulu
            window.close();
            // Jika browser tidak menutup (karena tab dibuka biasa bukan via popup script), fallback ke halaman sebelumnya atau data tamu
            setTimeout(function() {
                if (window.history.length > 1) {
                    window.history.back();
                } else {
                    window.location.href = "{{ route('guests.index') }}";
                }
            }, 150);
        }
    </script>

</body>
</html>
