@extends('layouts.app', ['headerTitle' => 'Dashboard Ringkasan Presensi & Klasifikasi'])

@section('content')
<div class="space-y-4 sm:space-y-6">

    <!-- Welcome Banner Responsif -->
    <div class="bg-gradient-to-r from-blue-700 via-indigo-700 to-slate-900 rounded-2xl text-white p-5 sm:p-8 shadow-md relative overflow-hidden">
        <div class="relative z-10 max-w-2xl">
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-white/90 text-[11px] sm:text-xs font-semibold backdrop-blur-sm mb-3">
                <i class="bi bi-calendar-event"></i>
                <span>{{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}</span>
            </div>
            <h2 class="text-xl sm:text-3xl font-extrabold tracking-tight">Halo, {{ auth()->user()->name }}!</h2>
            <p class="mt-2 text-xs sm:text-sm text-blue-100/90 leading-relaxed">
                Selamat datang di Sistem Pendataan Tamu. Anda login sebagai 
                <span class="font-bold underline decoration-amber-400 decoration-2">{{ auth()->user()->role_label }}</span>.
                Pantau status kehadiran tamu secara real-time.
            </p>

            <div class="mt-4 sm:mt-5 flex flex-col sm:flex-row flex-wrap gap-2.5 sm:gap-3">
                <a href="{{ route('guests.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-blue-500 hover:bg-blue-600 text-white font-bold text-xs rounded-xl shadow-sm transition">
                    <i class="bi bi-people-fill text-sm"></i>
                    <span>Buka Data Tamu & Presensi</span>
                </a>

                @if(auth()->user()->hasRole(['superadmin', 'koordinator']))
                    <a href="{{ route('guests.create') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white/10 hover:bg-white/20 text-white font-bold text-xs rounded-xl backdrop-blur-sm transition">
                        <i class="bi bi-person-plus-fill text-sm"></i>
                        <span>+ Tambah Tamu Baru</span>
                    </a>
                @endif

                @if(auth()->user()->isSuperAdmin())
                    <a href="{{ route('classifications.create') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-amber-500/20 hover:bg-amber-500/30 text-amber-200 border border-amber-400/30 font-bold text-xs rounded-xl transition">
                        <i class="bi bi-diagram-3-fill text-sm"></i>
                        <span>+ Tambah Klasifikasi</span>
                    </a>
                @endif
            </div>
        </div>

        <div class="absolute -right-8 -bottom-10 opacity-10 text-white pointer-events-none hidden md:block">
            <i class="bi bi-people-fill text-[240px]"></i>
        </div>
    </div>

    <!-- Event Selector Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="flex items-center gap-3 min-w-0">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-lg shrink-0">
                <i class="bi bi-calendar2-event-fill"></i>
            </div>
            <div class="min-w-0">
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">STATISTIK KEGIATAN:</span>
                <h3 class="text-sm sm:text-base font-black text-slate-800 truncate">{{ $currentEvent ? $currentEvent->title : 'Ringkasan Seluruh Kegiatan' }}</h3>
                @if($currentEvent)
                    <p class="text-xs text-slate-500 mt-0.5 truncate">
                        <i class="bi bi-calendar3 mr-1 text-indigo-500"></i>{{ $currentEvent->event_date ? $currentEvent->event_date->isoFormat('D MMMM Y') : '-' }} &bull;
                        <i class="bi bi-geo-alt-fill ml-1 mr-0.5 text-rose-500"></i>{{ $currentEvent->location ?? 'Tempat belum diatur' }}
                    </p>
                @endif
            </div>
        </div>

        <form method="GET" action="{{ route('dashboard') }}" class="w-full sm:w-auto shrink-0">
            <select name="event_id" onchange="this.form.submit()"
                    class="w-full sm:w-auto px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                <option value="all" {{ $eventId === 'all' ? 'selected' : '' }}>Semua Kegiatan</option>
                @foreach($events as $ev)
                    <option value="{{ $ev->id }}" {{ $eventId == $ev->id ? 'selected' : '' }}>
                        {{ $ev->title }} {{ $ev->is_active ? '★ (Aktif)' : '' }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    <!-- Attendance Stats Cards (1 Baris 2 Kartu di Mobile) -->
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 sm:gap-4">
        <!-- Card 1: Total Tamu (Full Baris di Mobile agar simetris dengan 2 kartu di bawahnya) -->
        <div class="col-span-2 sm:col-span-1 bg-white rounded-2xl p-3 sm:p-5 border border-slate-200/80 shadow-2xs flex items-center justify-between">
            <div>
                <p class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-slate-500">Total Tamu</p>
                <h3 class="text-xl sm:text-3xl font-black text-slate-800 mt-0.5">{{ number_format($totalGuests) }}</h3>
                <p class="text-[10px] sm:text-[11px] text-slate-400 mt-0.5">Undangan terdaftar</p>
            </div>
            <div class="w-9 h-9 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg sm:text-2xl shrink-0">
                <i class="bi bi-people-fill"></i>
            </div>
        </div>

        <!-- Card 2: Tamu Hadir -->
        <div class="col-span-1 bg-white rounded-2xl p-3 sm:p-5 border border-emerald-200/80 shadow-2xs flex items-center justify-between">
            <div class="min-w-0">
                <div class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                    <p class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-emerald-700 truncate">Hadir</p>
                </div>
                <h3 class="text-xl sm:text-3xl font-black text-emerald-600 mt-0.5">{{ number_format($presentGuests) }}</h3>
                <p class="text-[10px] sm:text-[11px] text-emerald-600 font-semibold mt-0.5 truncate">{{ $presentPercentage }}% hadir</p>
            </div>
            <div class="w-8 h-8 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-base sm:text-2xl shrink-0">
                <i class="bi bi-check-circle-fill"></i>
            </div>
        </div>

        <!-- Card 3: Tidak Hadir -->
        <div class="col-span-1 bg-white rounded-2xl p-3 sm:p-5 border border-rose-200/80 shadow-2xs flex items-center justify-between">
            <div class="min-w-0">
                <div class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-rose-500 shrink-0"></span>
                    <p class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-rose-700 truncate">Tidak Hadir</p>
                </div>
                <h3 class="text-xl sm:text-3xl font-black text-rose-600 mt-0.5">{{ number_format($absentGuests) }}</h3>
                <p class="text-[10px] sm:text-[11px] text-rose-600 font-semibold mt-0.5 truncate">{{ $absentPercentage }}% absen</p>
            </div>
            <div class="w-8 h-8 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-base sm:text-2xl shrink-0">
                <i class="bi bi-x-circle-fill"></i>
            </div>
        </div>
    </div>

    <!-- Classification Grid (1 Baris 2 Kartu di Mobile) -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-3.5 sm:px-6 sm:py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-xs sm:text-base font-bold text-slate-800 flex items-center gap-1.5">
                    <i class="bi bi-diagram-3 text-blue-600"></i>
                    <span>Status Kehadiran per Klasifikasi</span>
                </h3>
                <p class="text-[11px] text-slate-500 mt-0.5 hidden sm:block">Klasifikasi tempat duduk (VIP, TK 1, TK 2, TK 3, TK 4, dll.)</p>
            </div>
            @if(auth()->user()->isSuperAdmin())
                <a href="{{ route('classifications.index') }}" class="text-[11px] sm:text-xs font-bold text-blue-600 hover:text-blue-800 flex items-center gap-1 shrink-0">
                    <span>Kelola</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            @endif
        </div>

        <div class="p-3 sm:p-6 grid grid-cols-2 md:grid-cols-2 lg:grid-cols-3 gap-2 sm:gap-4">
            @forelse($classifications as $c)
                @php
                    $rateHadir = $c->total_assigned > 0 ? round(($c->hadir_count / $c->total_assigned) * 100) : 0;
                @endphp
                <div class="border border-slate-200 rounded-xl p-2.5 sm:p-4 hover:shadow-md transition bg-slate-50/50 flex flex-col justify-between space-y-2">
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] sm:text-xs font-black text-white shadow-2xs truncate" style="background-color: {{ $c->color_badge }};">
                                {{ $c->name }}
                            </span>
                        </div>
                        <p class="text-[11px] text-slate-500 line-clamp-1 hidden sm:block">{{ $c->description ?? 'Tidak ada keterangan.' }}</p>
                    </div>

                    <div class="pt-2 border-t border-slate-200/80">
                        <div class="flex items-center justify-between text-[10px] sm:text-xs mb-1">
                            <span class="text-slate-500 font-semibold hidden sm:inline">Hadir:</span>
                            <span class="font-bold text-emerald-600 truncate">{{ $c->hadir_count }}/{{ $c->total_assigned }} ({{ $rateHadir }}%)</span>
                        </div>
                        <!-- Progress bar -->
                        <div class="w-full bg-slate-200 rounded-full h-1.5 overflow-hidden flex">
                            <div class="bg-emerald-500 h-1.5" style="width: {{ $c->total_assigned > 0 ? ($c->hadir_count / $c->total_assigned)*100 : 0 }}%"></div>
                            <div class="bg-rose-500 h-1.5" style="width: {{ $c->total_assigned > 0 ? ($c->tidak_hadir_count / $c->total_assigned)*100 : 0 }}%"></div>
                        </div>

                        <div class="flex items-center justify-between text-[9px] sm:text-[11px] text-slate-500 mt-1.5 font-medium">
                            <span class="text-emerald-600 font-bold"><i class="bi bi-check"></i> {{ $c->hadir_count }}</span>
                            <span class="text-rose-600 font-bold"><i class="bi bi-x"></i> {{ $c->tidak_hadir_count }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-6 text-slate-400">
                    <i class="bi bi-inbox text-3xl mb-1 block text-slate-300"></i>
                    <p class="text-xs">Belum ada data klasifikasi.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Recent Check-ins -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 sm:px-6 sm:py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm sm:text-base font-bold text-slate-800 flex items-center gap-2">
                <i class="bi bi-clock-history text-emerald-600"></i>
                <span>Aktivitas Presensi Terkini</span>
            </h3>
            <a href="{{ route('guests.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-800 flex items-center gap-1 shrink-0">
                <span>Lihat Semua</span>
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <!-- Mobile Card List untuk Aktivitas Terkini -->
        <div class="block md:hidden divide-y divide-slate-100">
            @forelse($recentCheckIns as $guest)
                <div class="p-3.5 space-y-1.5">
                    <div class="flex items-center justify-between gap-2">
                        <h4 class="font-bold text-xs text-slate-900 truncate">{{ $guest->name }}</h4>
                        @if($guest->classification)
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold text-white shrink-0" style="background-color: {{ $guest->classification->color_badge }};">
                                {{ $guest->classification->name }}
                            </span>
                        @endif
                    </div>
                    <div class="flex items-center justify-between text-[11px] text-slate-500">
                        <span><i class="bi bi-clock mr-1 text-slate-400"></i>{{ $guest->check_in_time->format('H:i') }} ({{ $guest->check_in_time->diffForHumans() }})</span>
                        <span class="text-emerald-700 font-semibold"><i class="bi bi-person-check mr-0.5"></i>{{ $guest->checkedInByUser ? $guest->checkedInByUser->name : 'Sistem' }}</span>
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-slate-400 text-xs">
                    Belum ada aktivitas presensi tamu yang tercatat.
                </div>
            @endforelse
        </div>

        <!-- Desktop Table untuk Aktivitas Terkini -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-600 uppercase text-[11px] font-bold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-3">Waktu Masuk</th>
                        <th class="px-6 py-3">Nama Tamu & Kode</th>
                        <th class="px-6 py-3">Jabatan / Asal</th>
                        <th class="px-6 py-3">Klasifikasi</th>
                        <th class="px-6 py-3">Dicatat Oleh</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentCheckIns as $guest)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-6 py-3.5 whitespace-nowrap text-xs font-mono font-semibold text-slate-700">
                                <i class="bi bi-clock mr-1 text-slate-400"></i>
                                {{ $guest->check_in_time->format('H:i:s') }}
                                <span class="text-[10px] text-slate-400 block">{{ $guest->check_in_time->diffForHumans() }}</span>
                            </td>
                            <td class="px-6 py-3.5 whitespace-nowrap">
                                <div class="font-bold text-slate-800">{{ $guest->name }}</div>
                                <div class="text-xs font-mono text-slate-500">{{ $guest->guest_code }}</div>
                            </td>
                            <td class="px-6 py-3.5 whitespace-nowrap text-xs text-slate-600">
                                {{ $guest->institution ?? '-' }}
                            </td>
                            <td class="px-6 py-3.5 whitespace-nowrap">
                                @if($guest->classification)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold text-white" style="background-color: {{ $guest->classification->color_badge }};">
                                        {{ $guest->classification->name }}
                                    </span>
                                @else
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-3.5 whitespace-nowrap text-xs text-slate-600">
                                <i class="bi bi-person-check text-emerald-600 mr-1"></i>
                                {{ $guest->checkedInByUser ? $guest->checkedInByUser->name : 'Sistem' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-400 text-xs">
                                Belum ada aktivitas presensi tamu yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
