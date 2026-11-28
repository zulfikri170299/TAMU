<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Rekapitulasi Kehadiran Tamu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('select.css') }}">
    <style>
        /* Hapus header/footer bawaan browser (tanggal, judul, URL) saat cetak */
        @page {
            size: A4 portrait;
            /* margin: 0 menghilangkan area header & footer browser */
            margin: 0;
        }

        @media screen and (max-width: 1023px) {
            .report-table {
                table-layout: fixed;
                overflow-wrap: anywhere;
            }

            .report-table thead {
                font-size: clamp(5.5px, 1.7vw, 8px);
            }

            .report-table tbody {
                font-size: clamp(6.25px, 1.9vw, 9px);
            }

            .report-table th,
            .report-table td {
                padding: 0.25rem 1px;
                line-height: 1.25;
            }

            .report-table th {
                width: auto;
            }

            .report-table th:nth-child(1) { width: 5%; }
            .report-table th:nth-child(2) { width: 16%; }
            .report-table th:nth-child(3),
            .report-table th:nth-child(5),
            .report-table th:nth-child(8) { width: 11%; }
            .report-table th:nth-child(4) { width: 10%; }
            .report-table th:nth-child(6),
            .report-table th:nth-child(7),
            .report-table th:nth-child(9) { width: 12%; }
        }

        @media screen and (max-width: 639px) {
            table.report-table {
                width: calc(100% + 5rem);
            }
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
<body class="bg-slate-100 min-h-screen p-2.5 sm:p-6 text-slate-800">

    <!-- Top Action Bar Responsif -->
    <div class="max-w-4xl mx-auto mb-3 sm:mb-4 no-print bg-white p-3 sm:p-4 rounded-2xl border border-slate-200 shadow-sm">
        <!-- Baris 1: Judul & Deskripsi -->
        <div class="flex items-start justify-between gap-2 mb-3">
            <div>
                <h2 class="font-bold text-slate-800 text-xs sm:text-sm flex items-center gap-1.5">
                    <i class="bi bi-printer text-blue-600"></i>
                    <span>Cetak / Export Laporan Kehadiran Tamu</span>
                </h2>
            </div>

            <!-- Tombol Tutup / Kembali -->
            <button type="button" onclick="handleClose()" class="shrink-0 px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs rounded-xl transition flex items-center gap-1" aria-label="Tutup laporan" title="Tutup / Kembali">
                <i class="bi bi-x-lg text-xs"></i>
                <span class="hidden sm:inline">Tutup</span>
            </button>
        </div>

        <!-- Baris 2: Selector Kegiatan + 3 Tombol Ekspor -->
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
            <!-- Selector Event -->
            <form method="GET" action="{{ route('guests.report') }}" class="w-full min-w-0 sm:flex-1">
                <input type="hidden" name="classification_id" value="{{ request('classification_id') }}">
                <input type="hidden" name="status" value="{{ request('status') }}">
                <select name="event_id" onchange="this.form.submit()" aria-label="Kegiatan" class="w-full min-w-0 px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs font-semibold text-slate-700">
                    <option value="all" {{ request('event_id') === 'all' ? 'selected' : '' }}>Semua Kegiatan</option>
                    @foreach($events as $ev)
                        <option value="{{ $ev->id }}" {{ ($selectedEvent?->id ?? '') == $ev->id ? 'selected' : '' }}>{{ $ev->title }}</option>
                    @endforeach
                </select>
            </form>

            <!-- 3 Tombol Format -->
            <div class="grid grid-cols-3 gap-1.5 sm:flex sm:shrink-0 sm:gap-2">
                <!-- Tombol PDF / Print -->
                <button onclick="window.print()"
                        class="flex min-h-9 min-w-0 items-center justify-center gap-1 whitespace-nowrap rounded-lg bg-blue-600 px-1.5 text-[10px] font-semibold text-white transition hover:bg-blue-700 sm:px-3 sm:text-xs"
                        title="Cetak atau simpan sebagai PDF (A4)">
                    <i class="bi bi-filetype-pdf text-xs" aria-hidden="true"></i>
                    <span>PDF / Print</span>
                </button>

                <!-- Tombol Excel -->
                <a href="{{ route('guests.export.excel', request()->all()) }}"
                   class="flex min-h-9 min-w-0 items-center justify-center gap-1 whitespace-nowrap rounded-lg bg-emerald-600 px-1.5 text-[10px] font-semibold text-white transition hover:bg-emerald-700 sm:px-3 sm:text-xs"
                   title="Download sebagai file Excel (.xls)">
                    <i class="bi bi-filetype-xls text-xs" aria-hidden="true"></i>
                    <span>Excel (.xls)</span>
                </a>

                <!-- Tombol Word -->
                <a href="{{ route('guests.export.word', request()->all()) }}"
                   class="flex min-h-9 min-w-0 items-center justify-center gap-1 whitespace-nowrap rounded-lg bg-indigo-600 px-1.5 text-[10px] font-semibold text-white transition hover:bg-indigo-700 sm:px-3 sm:text-xs"
                   title="Download sebagai file Word (.doc)">
                    <i class="bi bi-filetype-doc text-xs" aria-hidden="true"></i>
                    <span>Word (.doc)</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Printable Paper Sheet (Desain Pas Kertas A4) -->
    <div class="printable-sheet max-w-4xl mx-auto bg-white p-3 sm:p-6 lg:p-10 rounded-2xl shadow-sm border border-slate-200">
        
        <!-- Header Laporan (Garis di bawah mengikuti panjang teks judul) -->
        <div class="mb-3 text-center sm:mb-5">
            <h1 class="text-[11px] sm:text-xl font-black uppercase tracking-tight text-slate-900 leading-snug inline-block border-b-2 border-slate-900 pb-2">
                LAPORAN DAFTAR KEHADIRAN TAMU
            </h1>
        </div>

        <!-- Ringkasan Rekapan (Total Tamu | Konfirmasi Kehadiran | Kehadiran Hari H — dalam 1 baris masing-masing) -->
        <div class="mb-3 space-y-1.5 sm:mb-4 sm:space-y-2">
            {{-- Baris 1: Total Tamu --}}
            <div class="flex items-center gap-1.5 p-2 bg-slate-50 border border-slate-200 rounded-lg text-[9.5px] sm:gap-3 sm:text-xs">
                <span class="flex-1 font-bold text-slate-700 uppercase tracking-wide sm:w-36 sm:flex-none">Total Tamu</span>
                <span class="font-black text-slate-900 text-[11px] sm:text-base">{{ $guests->count() }}</span>
                <span class="text-slate-600 text-[8.5px] sm:text-[11px]">orang terdaftar</span>
            </div>

            {{-- Baris 2: Konfirmasi Kehadiran (Hadir & Tidak Hadir dalam 1 form/baris) --}}
            <div class="flex items-center gap-1.5 p-2 bg-blue-50 border border-blue-200 rounded-lg text-[9.5px] sm:gap-3 sm:text-xs">
                <span class="min-w-0 flex-1 font-bold text-blue-800 uppercase tracking-wide sm:w-36 sm:flex-none">Konfirmasi Kehadiran</span>
                <span class="inline-flex shrink-0 items-center gap-1 whitespace-nowrap rounded border border-emerald-300 bg-emerald-100 px-1.5 py-0.5 text-[8.5px] font-bold text-emerald-800 sm:px-2 sm:text-[11px]">
                    <span>Hadir:</span>
                    <span class="font-black text-[9.5px] sm:text-sm">{{ $guests->where('attendance_status', 'hadir')->count() }}</span>
                </span>
                <span class="inline-flex shrink-0 items-center gap-1 whitespace-nowrap rounded border border-rose-300 bg-rose-100 px-1.5 py-0.5 text-[8.5px] font-bold text-rose-800 sm:px-2 sm:text-[11px]">
                    <span>Tidak Hadir:</span>
                    <span class="font-black text-[9.5px] sm:text-sm">{{ $guests->where('attendance_status', 'tidak_hadir')->count() }}</span>
                </span>
            </div>

            {{-- Baris 3: Kehadiran Hari H (Hadir & Tidak Hadir dalam 1 form/baris) --}}
            <div class="flex items-center gap-1.5 p-2 bg-indigo-50 border border-indigo-200 rounded-lg text-[9.5px] sm:gap-3 sm:text-xs">
                <span class="min-w-0 flex-1 font-bold text-indigo-800 uppercase tracking-wide sm:w-36 sm:flex-none">Kehadiran Hari H</span>
                <span class="inline-flex shrink-0 items-center gap-1 whitespace-nowrap rounded border border-emerald-300 bg-emerald-100 px-1.5 py-0.5 text-[8.5px] font-bold text-emerald-800 sm:px-2 sm:text-[11px]">
                    <span>Hadir:</span>
                    <span class="font-black text-[9.5px] sm:text-sm">{{ $dayHPresentCount }}</span>
                </span>
                <span class="inline-flex shrink-0 items-center gap-1 whitespace-nowrap rounded border border-rose-300 bg-rose-100 px-1.5 py-0.5 text-[8.5px] font-bold text-rose-800 sm:px-2 sm:text-[11px]">
                    <span>Tidak Hadir:</span>
                    <span class="font-black text-[9.5px] sm:text-sm">{{ $dayHAbsentCount }}</span>
                </span>
            </div>
        </div>

        <!-- Table Data (Rata Tengah pada Header) -->
        <div role="region" aria-label="Tabel laporan kehadiran" tabindex="0"
             class="overflow-x-auto focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-600 print:overflow-visible">
            <table class="report-table w-full text-left text-xs text-slate-800 border-collapse border border-slate-400">
                <thead class="bg-slate-100 text-slate-900 uppercase font-black text-[10px]">
                    <tr>
                        <th scope="col" class="p-1.5 border border-slate-400 text-center w-8 font-black">NO</th>
                        <th scope="col" class="p-1.5 border border-slate-400 font-black">NAMA</th>
                        <th scope="col" class="p-1.5 border border-slate-400 font-black">JABATAN</th>
                        <th scope="col" class="p-1.5 border border-slate-400 text-center w-20 font-black">KLASIFIKASI</th>
                        <th scope="col" class="p-1.5 border border-slate-400 font-black">INSTANSI</th>
                        <th scope="col" class="p-1.5 border border-slate-400 text-center w-24 font-black">KONFIRMASI KEHADIRAN</th>
                        <th scope="col" class="p-1.5 border border-slate-400 text-center w-24 font-black">KEHADIRAN HARI H</th>
                        <th scope="col" class="p-1.5 border border-slate-400 text-center w-24 font-black">POSISI TEMPAT DUDUK</th>
                        <th scope="col" class="p-1.5 border border-slate-400 font-black">KETERANGAN</th>
                    </tr>
                </thead>
                <tbody class="text-[11px]">
                    @forelse($guests as $index => $g)
                        <tr class="{{ $loop->even ? 'bg-slate-50/50' : 'bg-white' }}">
                            <td class="p-1.5 border border-slate-400 text-center font-bold">{{ $index + 1 }}</td>
                            <td class="p-1.5 border border-slate-400 font-bold uppercase text-slate-900">{{ $g->name }}</td>
                            <td class="p-1.5 border border-slate-400 uppercase text-slate-800">
                                {{ $g->position ?: ($g->institution ?: '-') }}
                            </td>
                            <td class="p-1.5 border border-slate-400 text-center font-bold uppercase text-slate-900">
                                {{ $g->classification ? $g->classification->name : '-' }}
                            </td>
                            <td class="p-1.5 border border-slate-400 uppercase text-slate-800">
                                {{ $g->institution ?? '-' }}
                            </td>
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
