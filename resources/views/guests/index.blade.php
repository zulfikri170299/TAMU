@extends('layouts.app', ['headerTitle' => 'Data Tamu & Kehadiran'])

@section('content')
<div class="space-y-2.5 sm:space-y-6">

    @if(!$currentEvent)
        <!-- LANGKAH 1: MODEL PILIHAN NAMA KEGIATAN YANG SANGAT MENARIK -->
        <div class="space-y-4">
            <!-- Header Banner Pemilihan Kegiatan -->
            <div class="bg-gradient-to-r from-blue-700 via-indigo-700 to-slate-900 text-white p-4 sm:p-6 rounded-2xl shadow-md flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-white/10 backdrop-blur-xs text-white border border-white/20 flex items-center justify-center text-xl shrink-0 shadow-inner">
                        <i class="bi bi-calendar2-week-fill text-blue-200"></i>
                    </div>
                    <div>
                        <h3 class="text-base sm:text-lg font-black tracking-tight">Pilih Nama Kegiatan (Acara)</h3>
                        <p class="text-xs text-blue-100/90 mt-0.5">Pilih kegiatan yang ingin Anda buka untuk melihat daftar presensi tamu.</p>
                    </div>
                </div>

                @if(auth()->user()->hasRole(['superadmin', 'koordinator']))
                    <a href="{{ route('events.create') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white text-blue-900 hover:bg-blue-50 font-bold text-xs rounded-xl shadow-sm transition shrink-0">
                        <i class="bi bi-calendar-plus-fill text-blue-600"></i>
                        <span>+ Tambah Nama Kegiatan</span>
                    </a>
                @endif
            </div>

            <!-- Grid Kartu Pilihan Kegiatan (Sangat Menarik & Interaktif) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 sm:gap-4">
                @forelse($events as $ev)
                    <div class="bg-white rounded-2xl border transition duration-200 hover:-translate-y-0.5 hover:shadow-md p-3.5 sm:p-5 flex flex-col justify-between {{ $ev->is_active ? 'border-blue-400 ring-2 ring-blue-100/70 shadow-sm' : 'border-slate-200 shadow-2xs hover:border-blue-300' }}">
                        <div>
                            <!-- Baris Atas: Badge Status & Menu Aksi -->
                            <div class="flex items-center justify-between gap-2 mb-2.5">
                                <div>
                                    @if($ev->is_active)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-800 border border-emerald-300">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                            <span>Sedang Berlangsung</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-slate-100 text-slate-500">
                                            Arsip Acara
                                        </span>
                                    @endif
                                </div>

                                @if(auth()->user()->hasRole(['superadmin', 'koordinator']))
                                    <div class="flex items-center gap-1">
                                        <a href="{{ route('events.edit', $ev) }}" class="p-1.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition text-xs" title="Edit Kegiatan">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('events.destroy', $ev) }}" method="POST"
                                              onsubmit="return confirm('Hapus kegiatan \'{{ $ev->title }}\'?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition text-xs" title="Hapus Kegiatan">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>

                            <!-- Baris Tengah: Info Kalender & Judul Kegiatan -->
                            <div class="flex items-start gap-3">
                                <!-- Kotak Mini Kalender -->
                                <div class="w-12 h-13 rounded-xl bg-gradient-to-b from-blue-600 to-indigo-700 text-white flex flex-col items-center justify-center shrink-0 shadow-xs p-1">
                                    <span class="text-[9px] uppercase font-black tracking-wider text-blue-200 leading-none">
                                        {{ $ev->event_date ? $ev->event_date->format('M') : 'TGL' }}
                                    </span>
                                    <span class="text-base font-black leading-tight mt-0.5">
                                        {{ $ev->event_date ? $ev->event_date->format('d') : '--' }}
                                    </span>
                                    <span class="text-[8px] text-blue-200/90 leading-none">
                                        {{ $ev->event_date ? $ev->event_date->format('Y') : '' }}
                                    </span>
                                </div>

                                <!-- Judul & Lokasi -->
                                <div class="min-w-0 flex-1">
                                    <a href="{{ route('guests.index', ['event_id' => $ev->id]) }}" class="block group">
                                        <h4 class="font-bold text-sm sm:text-base text-slate-900 group-hover:text-blue-600 transition leading-snug">
                                            {{ $ev->title }}
                                        </h4>
                                    </a>
                                    <p class="text-[11px] text-slate-500 mt-1 flex items-center gap-1.5">
                                        <i class="bi bi-geo-alt-fill text-rose-500 shrink-0"></i>
                                        <span class="truncate">{{ $ev->location ?? 'Tempat / Lokasi belum ditentukan' }}</span>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Baris Bawah: Statistik Ringkas (Total, Hadir, Tidak Hadir) & Tombol Masuk -->
                        <div class="mt-3 pt-2.5 border-t border-slate-100 flex flex-wrap sm:flex-nowrap items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-1.5 text-xs">
                                <span class="bg-slate-100 px-2 py-0.5 rounded-md font-bold text-slate-700 text-[10px] sm:text-[11px]">
                                    {{ $ev->total_guests }} Tamu
                                </span>
                                <span class="text-emerald-600 font-bold text-[10px] sm:text-[11px] flex items-center gap-1">
                                    <i class="bi bi-check-circle-fill"></i> {{ $ev->present_guests }} Hadir
                                </span>
                                <span class="text-rose-600 font-bold text-[10px] sm:text-[11px] flex items-center gap-1">
                                    <i class="bi bi-x-circle-fill"></i> {{ $ev->absent_guests }} Tidak Hadir
                                </span>
                            </div>

                            <a href="{{ route('guests.index', ['event_id' => $ev->id]) }}"
                               class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-xs transition group shrink-0">
                                <span>Pilih Kegiatan</span>
                                <i class="bi bi-arrow-right text-xs group-hover:translate-x-0.5 transition-transform"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-8 sm:p-12 text-center text-slate-400">
                        <i class="bi bi-calendar-x text-5xl mb-3 block text-slate-300"></i>
                        <h4 class="text-base font-bold text-slate-700">Belum Ada Nama Kegiatan</h4>
                        <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">Tambahkan nama kegiatan terlebih dahulu agar data tamu dapat dikelompokkan sesuai acara.</p>
                        @if(auth()->user()->hasRole(['superadmin', 'koordinator']))
                            <div class="mt-4">
                                <a href="{{ route('events.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow transition">
                                    <i class="bi bi-plus-lg"></i>
                                    <span>+ Buat Kegiatan Pertama</span>
                                </a>
                            </div>
                        @endif
                    </div>
                @endforelse
            </div>
        </div>

    @else
        <!-- LANGKAH 2: TAMPILKAN DATA TAMU UNTUK KEGIATAN TERPILIH -->
        <div x-data="{ showFilter: {{ request()->hasAny(['search', 'classification_id', 'status']) ? 'true' : 'false' }} }" class="space-y-2.5 sm:space-y-6">

        <!-- TAMPILAN MOBILE: NAMA KEGIATAN & MENU FILTER / GANTI / TAMBAH -->
        <div class="block sm:hidden bg-white p-2.5 sm:p-3 rounded-xl border border-slate-200 shadow-2xs">
            <div class="flex items-center justify-between gap-2">
                <div class="min-w-0 flex-1">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-indigo-600 block leading-none mb-1">Nama Kegiatan:</span>
                    <h3 class="text-sm font-black text-slate-900 truncate leading-snug">{{ $currentEvent->title }}</h3>
                </div>
                <div class="flex items-center gap-1 shrink-0">
                    <!-- Tombol Menu Filter (Di Sebelah Kiri Menu Ganti) -->
                    <button @click="showFilter = !showFilter" type="button"
                            :class="showFilter ? 'bg-blue-600 text-white shadow-2xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                            class="px-2 py-1 text-[11px] font-bold rounded-lg flex items-center gap-1 transition"
                            title="Tampilkan / Sembunyikan Filter">
                        <i class="bi bi-funnel-fill text-[10px]"></i>
                        <span>Filter</span>
                        @if(request()->hasAny(['search', 'classification_id', 'status']))
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                        @endif
                    </button>

                    <!-- Menu Ganti -->
                    <a href="{{ route('guests.index') }}" class="px-2 py-1 text-[11px] font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg flex items-center gap-1" title="Ganti Kegiatan">
                        <i class="bi bi-arrow-left-right text-[10px]"></i>
                        <span>Ganti</span>
                    </a>

                    <!-- Menu + Tamu -->
                    @if(auth()->user()->hasRole(['superadmin', 'koordinator']))
                        <a href="{{ route('guests.create', ['event_id' => $currentEvent->id]) }}" class="px-2.5 py-1 text-[11px] font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-lg flex items-center gap-1 shadow-2xs">
                            <i class="bi bi-plus-lg text-[10px]"></i>
                            <span>Tamu</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- TAMPILAN DESKTOP: BANNER NAMA KEGIATAN -->
        <div class="hidden sm:flex bg-gradient-to-r from-slate-900 via-indigo-950 to-blue-950 text-white px-5 py-4 rounded-2xl shadow-md items-center justify-between gap-3.5">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-blue-500/20 text-blue-400 border border-blue-500/30 flex items-center justify-center text-lg shrink-0">
                    <i class="bi bi-calendar2-event-fill"></i>
                </div>
                <div class="min-w-0">
                    <span class="text-[10px] font-black uppercase tracking-widest text-indigo-300 block leading-none mb-0.5">Nama Kegiatan</span>
                    <h3 class="text-sm sm:text-base font-black leading-snug text-white truncate">{{ $currentEvent->title }}</h3>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('guests.index') }}" class="inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-white/10 hover:bg-white/20 text-white rounded-xl text-xs font-bold transition">
                    <i class="bi bi-arrow-left-right"></i>
                    <span>Pilih Kegiatan Lain</span>
                </a>

                @if(auth()->user()->hasRole(['superadmin', 'koordinator']))
                    <a href="{{ route('guests.create', ['event_id' => $currentEvent->id]) }}"
                       class="inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-bold shadow-sm transition">
                        <i class="bi bi-person-plus-fill"></i>
                        <span>+ Tambah Tamu</span>
                    </a>
                @endif
            </div>
        </div>

        <!-- Filter & Search Bar (Sembunyi di Mobile kecuali Tombol Filter Diklik, Selalu Tampil di Desktop) -->
        <div :class="showFilter ? 'block' : 'hidden sm:block'"
             class="bg-white p-2.5 sm:p-4 rounded-xl sm:rounded-2xl border border-slate-200 shadow-2xs">
            <form method="GET" action="{{ route('guests.index') }}" class="grid grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-3">
                <input type="hidden" name="event_id" value="{{ $currentEvent->id }}">

                <!-- Input Pencarian (Full di Mobile) -->
                <div class="col-span-2 lg:col-span-1 relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 sm:pl-3 flex items-center pointer-events-none text-slate-400">
                        <i class="bi bi-search text-xs"></i>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}"
                           class="w-full pl-8 sm:pl-9 pr-3 py-1.5 sm:py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition"
                           placeholder="Cari nama, jabatan, keterangan...">
                </div>

                <!-- Filter 1: Klasifikasi (1 Baris berdua dengan Status di Mobile) -->
                <div class="col-span-1">
                    <select name="classification_id" onchange="this.form.submit()"
                            class="w-full px-2 sm:px-3 py-1.5 sm:py-2 bg-slate-50 border border-slate-300 rounded-xl text-[11px] sm:text-xs font-semibold focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition">
                        <option value="">Semua Klasifikasi</option>
                        @foreach($classifications as $c)
                            <option value="{{ $c->id }}" {{ request('classification_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter 2: Status (1 Baris berdua dengan Klasifikasi di Mobile) -->
                <div class="col-span-1">
                    <select name="status" onchange="this.form.submit()"
                            class="w-full px-2 sm:px-3 py-1.5 sm:py-2 bg-slate-50 border border-slate-300 rounded-xl text-[11px] sm:text-xs font-semibold focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition">
                        <option value="">Semua Status</option>
                        <option value="hadir" {{ request('status') == 'hadir' ? 'selected' : '' }}>Hadir</option>
                        <option value="tidak_hadir" {{ request('status') == 'tidak_hadir' ? 'selected' : '' }}>Tidak Hadir</option>
                    </select>
                </div>

                <!-- Tombol Submit & Reset -->
                <div class="col-span-2 lg:col-span-1 flex items-center gap-1.5 sm:gap-2">
                    <button type="submit" class="flex-1 py-1.5 sm:py-2 bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs rounded-xl transition">
                        Cari / Filter
                    </button>
                    @if(request()->hasAny(['search', 'classification_id', 'status']))
                        <a href="{{ route('guests.index', ['event_id' => $currentEvent->id]) }}" class="px-2.5 py-1.5 sm:py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs shrink-0 flex items-center justify-center" title="Reset Filter">
                            <i class="bi bi-x-circle text-sm"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- ========================================== -->
        <!-- 1. TAMPILAN MOBILE: KARTU TAMU RESPONSIF   -->
        <!-- (Status di bawah klasifikasi, sejajar keterangan)-->
        <!-- ========================================== -->
        <div class="block md:hidden space-y-2">
            @forelse($guests as $guest)
                <div class="bg-white rounded-xl border border-slate-200 shadow-2xs p-2.5 space-y-1.5 transition hover:shadow-xs">
                    <!-- Baris 1: Nomor, Nama & Jabatan (Kiri) & Badge Klasifikasi (Kanan) -->
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-start gap-2 min-w-0 flex-1">
                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-blue-50 border border-blue-200 text-blue-900 font-black text-sm shrink-0 shadow-2xs">
                                {{ $guests->firstItem() + $loop->index }}
                            </span>
                            <div class="min-w-0 flex-1 pt-0.5">
                                <h4 class="font-bold text-slate-900 text-xs leading-snug uppercase break-words">
                                    {{ $guest->name }}
                                </h4>
                                @if($guest->institution)
                                    <p class="text-[11px] text-slate-500 font-semibold uppercase mt-0.5 flex items-center gap-1">
                                        <i class="bi bi-briefcase text-slate-400 text-[10px]"></i>
                                        <span class="truncate">{{ $guest->institution }}</span>
                                    </p>
                                @endif
                            </div>
                        </div>

                        <!-- Klasifikasi Badge (Kanan Atas) -->
                        <div class="shrink-0 text-right">
                            @if($guest->classification)
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-black text-white shadow-2xs whitespace-nowrap"
                                      style="background-color: {{ $guest->classification->color_badge ?? '#2563eb' }};">
                                    {{ $guest->classification->name }}
                                </span>
                            @else
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-semibold bg-slate-100 text-slate-500 whitespace-nowrap">
                                    -
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Baris 2: Keterangan (Kiri) & Status Kehadiran di Bawah Klasifikasi (Kanan) -->
                    <div class="flex items-center justify-between gap-2 pt-1 border-t border-slate-100">
                        <!-- Keterangan (Kiri) -->
                        <div class="min-w-0 flex-1">
                            @if($guest->notes)
                                <div class="bg-slate-50 border border-slate-150 rounded-lg px-2 py-0.5 text-[10px] text-slate-600 flex items-center gap-1">
                                    <i class="bi bi-info-circle text-slate-400 shrink-0 text-[10px]"></i>
                                    <span class="truncate leading-tight">{{ $guest->notes }}</span>
                                </div>
                            @else
                                <span class="text-[10px] text-slate-300 italic">-</span>
                            @endif
                        </div>

                        <!-- Status Kehadiran (Kanan, Di Bawah Klasifikasi, Sejajar Keterangan) -->
                        <div class="shrink-0 flex items-center gap-1 text-right">
                            @if(auth()->user()->hasRole('anggota'))
                                <span class="inline-flex items-center gap-1 text-[11px] font-bold uppercase whitespace-nowrap {{ $guest->attendance_status === 'hadir' ? 'text-emerald-700' : 'text-rose-700' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $guest->attendance_status === 'hadir' ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                    <span>{{ $guest->attendance_status === 'hadir' ? 'HADIR' : 'TIDAK HADIR' }}</span>
                                </span>
                            @else
                                <div class="inline-flex items-center rounded-lg border border-slate-200 bg-slate-50 p-0.5 gap-0.5">
                                    <form action="{{ route('guests.mark', $guest) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="status" value="hadir">
                                        <button type="submit"
                                                class="px-1.5 py-0.5 rounded text-[9px] font-bold uppercase transition {{ $guest->attendance_status === 'hadir' ? 'bg-emerald-600 text-white shadow-2xs' : 'bg-white text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 border border-slate-200' }}">
                                            Hadir
                                        </button>
                                    </form>

                                    <form action="{{ route('guests.mark', $guest) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="status" value="tidak_hadir">
                                        <button type="submit"
                                                class="px-1.5 py-0.5 rounded text-[9px] font-bold uppercase transition {{ $guest->attendance_status === 'tidak_hadir' ? 'bg-rose-600 text-white shadow-2xs' : 'bg-white text-slate-600 hover:bg-rose-50 hover:text-rose-700 border border-slate-200' }}">
                                            Tidak
                                        </button>
                                    </form>
                                </div>

                                <!-- Aksi Edit & Hapus (Superadmin/Koordinator) -->
                                <div class="inline-flex items-center gap-0.5 shrink-0 ml-0.5">
                                    <a href="{{ route('guests.edit', $guest) }}"
                                       class="w-6 h-6 flex items-center justify-center bg-indigo-50 hover:bg-indigo-100 text-indigo-700 rounded-md transition text-xs"
                                       title="Edit Tamu">
                                        <i class="bi bi-pencil-square text-[10px]"></i>
                                    </a>

                                    <form action="{{ route('guests.destroy', $guest) }}" method="POST"
                                          onsubmit="return confirm('Hapus tamu {{ $guest->name }}?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="w-6 h-6 flex items-center justify-center bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-md transition text-xs"
                                                title="Hapus Tamu">
                                            <i class="bi bi-trash3 text-[10px]"></i>
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-400">
                    <i class="bi bi-people text-4xl mb-2 block text-slate-300"></i>
                    <p class="text-sm font-semibold text-slate-600">Belum ada data tamu untuk kegiatan ini.</p>
                    @if(auth()->user()->hasRole(['superadmin', 'koordinator']))
                        <p class="text-xs text-slate-400 mt-1">Klik tombol "+ Tambah Tamu" di atas untuk menambahkan data.</p>
                    @endif
                </div>
            @endforelse

            @if($guests->hasPages())
                <div class="pt-2">
                    {{ $guests->links() }}
                </div>
            @endif
        </div>

        <!-- ============================================== -->
        <!-- 2. TAMPILAN DESKTOP: TABEL RESMI BERGARIS      -->
        <!-- (Sesuai format dokumen resmi: NO, NAMA, dll.) -->
        <!-- ============================================== -->
        <div class="hidden md:block bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden p-5 sm:p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm text-slate-800 border-collapse border border-slate-300">
                    <thead class="bg-slate-100 text-slate-900 uppercase font-black tracking-wider">
                        <tr>
                            <th class="border border-slate-300 px-3 py-3 text-center w-12 font-black">NO</th>
                            <th class="border border-slate-300 px-4 py-3 font-black">NAMA</th>
                            <th class="border border-slate-300 px-4 py-3 font-black">JABATAN</th>
                            <th class="border border-slate-300 px-3 py-3 text-center w-28 font-black">KLASIFIKASI</th>
                            <th class="border border-slate-300 px-3 py-3 text-center font-black">STATUS KEHADIRAN</th>
                            <th class="border border-slate-300 px-4 py-3 font-black">KETERANGAN</th>
                            @if(auth()->user()->hasRole(['superadmin', 'koordinator']))
                                <th class="border border-slate-300 px-3 py-3 text-center w-24 font-black">AKSI</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($guests as $guest)
                            <tr class="hover:bg-slate-50 transition">
                                <!-- 0. NO -->
                                <td class="border border-slate-300 px-3 py-2.5 text-center font-bold text-slate-800">
                                    {{ $guests->firstItem() + $loop->index }}
                                </td>

                                <!-- 1. NAMA -->
                                <td class="border border-slate-300 px-4 py-2.5 text-slate-900 uppercase font-semibold">
                                    {{ $guest->name }}
                                </td>

                                <!-- 2. JABATAN -->
                                <td class="border border-slate-300 px-4 py-2.5 text-slate-700 uppercase">
                                    {{ $guest->institution ?: '-' }}
                                </td>

                                <!-- 3. KLASIFIKASI -->
                                <td class="border border-slate-300 px-3 py-2.5 text-center font-bold text-slate-800 uppercase whitespace-nowrap">
                                    {{ $guest->classification ? $guest->classification->name : '-' }}
                                </td>

                                <!-- 4. STATUS KEHADIRAN -->
                                <td class="border border-slate-300 px-3 py-2 text-center whitespace-nowrap">
                                    @if(auth()->user()->hasRole('anggota'))
                                        {{-- Anggota hanya melihat tulisan biasa tanpa blok --}}
                                        <span class="text-xs font-bold text-slate-800 uppercase">
                                            {{ $guest->attendance_status === 'hadir' ? 'HADIR' : 'TIDAK HADIR' }}
                                        </span>
                                    @else
                                        {{-- Superadmin & Koordinator dapat merubah status --}}
                                        <div class="inline-flex items-center rounded border border-slate-200 bg-slate-50 p-0.5 gap-1">
                                            <form action="{{ route('guests.mark', $guest) }}" method="POST" class="inline">
                                                @csrf
                                                <input type="hidden" name="status" value="hadir">
                                                <button type="submit"
                                                        class="px-2.5 py-1 rounded text-[11px] font-bold uppercase transition {{ $guest->attendance_status === 'hadir' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 border border-slate-200' }}"
                                                        title="Tandai Hadir">
                                                    HADIR
                                                </button>
                                            </form>

                                            <form action="{{ route('guests.mark', $guest) }}" method="POST" class="inline">
                                                @csrf
                                                <input type="hidden" name="status" value="tidak_hadir">
                                                <button type="submit"
                                                        class="px-2.5 py-1 rounded text-[11px] font-bold uppercase transition {{ $guest->attendance_status === 'tidak_hadir' ? 'bg-rose-600 text-white shadow-xs' : 'bg-white text-slate-600 hover:bg-rose-50 hover:text-rose-700 border border-slate-200' }}"
                                                        title="Tandai Tidak Hadir">
                                                    TIDAK HADIR
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </td>

                                <!-- 5. KETERANGAN -->
                                <td class="border border-slate-300 px-4 py-2.5 text-slate-700">
                                    {{ $guest->notes ?: '-' }}
                                </td>

                                <!-- 6. AKSI (Hanya Superadmin & Koordinator) -->
                                @if(auth()->user()->hasRole(['superadmin', 'koordinator']))
                                    <td class="border border-slate-300 px-3 py-2 whitespace-nowrap text-center">
                                        <div class="inline-flex items-center justify-center gap-1.5">
                                            <a href="{{ route('guests.edit', $guest) }}"
                                               class="w-7 h-7 flex items-center justify-center bg-indigo-50 hover:bg-indigo-100 text-indigo-600 rounded-lg transition text-sm"
                                               title="Edit Tamu">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            <form action="{{ route('guests.destroy', $guest) }}" method="POST" onsubmit="return confirm('Hapus tamu {{ $guest->name }}?')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="w-7 h-7 flex items-center justify-center bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg transition text-sm"
                                                        title="Hapus Tamu">
                                                    <i class="bi bi-trash3"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->hasRole(['superadmin', 'koordinator']) ? 7 : 6 }}" class="border border-slate-300 px-6 py-12 text-center text-slate-400">
                                    <i class="bi bi-people text-4xl mb-2 block text-slate-300"></i>
                                    <p class="text-sm font-semibold text-slate-600">Belum ada data tamu untuk kegiatan ini.</p>
                                    @if(auth()->user()->hasRole(['superadmin', 'koordinator']))
                                        <p class="text-xs text-slate-400 mt-1">Klik tombol "+ Tambah Tamu" di kanan atas untuk menambahkan data tamu.</p>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($guests->hasPages())
                <div class="px-5 py-4 border-t border-slate-100 bg-slate-50 mt-4 rounded-xl">
                    {{ $guests->links() }}
                </div>
            @endif
        </div>
        </div>
    @endif

</div>
@endsection
