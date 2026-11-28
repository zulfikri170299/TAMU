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
                    <div onclick="window.location='{{ route('guests.index', ['event_id' => $ev->id]) }}'"
                         class="bg-white rounded-2xl border transition duration-200 hover:-translate-y-0.5 hover:shadow-md p-3.5 sm:p-5 flex flex-col justify-between cursor-pointer {{ $ev->is_active ? 'border-blue-400 ring-2 ring-blue-100/70 shadow-sm' : 'border-slate-200 shadow-2xs hover:border-blue-300' }}">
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
                                    <div class="flex items-center gap-1" onclick="event.stopPropagation()">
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

                        <div class="mt-3 flex flex-wrap items-end justify-between gap-3 border-t border-slate-100 pt-2.5">
                            <div class="grid gap-1.5 text-[11px]">
                                <span class="w-fit rounded-md bg-slate-100 px-2 py-0.5 font-bold text-slate-700">
                                    {{ $ev->total_guests }} Tamu
                                </span>
                                <dl class="grid gap-1 sm:grid-cols-[auto_1fr] sm:gap-x-3" onclick="event.stopPropagation()">
                                    <dt id="confirmation-{{ $ev->id }}" class="font-semibold text-slate-700">Konfirmasi Kehadiran</dt>
                                    <dd class="flex flex-wrap gap-x-2 gap-y-1 font-semibold tabular-nums">
                                        <a href="{{ route('guests.index', ['event_id' => $ev->id, 'status' => 'hadir']) }}" aria-describedby="confirmation-{{ $ev->id }}"
                                           class="rounded text-emerald-700 underline decoration-emerald-700/40 underline-offset-2 hover:decoration-current focus-visible:outline focus-visible:outline-2">
                                            <i class="bi bi-check-circle-fill" aria-hidden="true"></i> {{ $ev->present_guests }} Hadir
                                        </a>
                                        <a href="{{ route('guests.index', ['event_id' => $ev->id, 'status' => 'tidak_hadir']) }}" aria-describedby="confirmation-{{ $ev->id }}"
                                           class="rounded text-rose-700 underline decoration-rose-700/40 underline-offset-2 hover:decoration-current focus-visible:outline focus-visible:outline-2">
                                            <i class="bi bi-x-circle-fill" aria-hidden="true"></i> {{ $ev->absent_guests }} Tidak Hadir
                                        </a>
                                    </dd>
                                    <dt id="day-h-attendance-{{ $ev->id }}" class="mt-1 font-semibold text-slate-700 sm:mt-0">Kehadiran Hari H</dt>
                                    <dd class="flex flex-wrap gap-x-2 gap-y-1 font-semibold tabular-nums">
                                        <a href="{{ route('guests.index', ['event_id' => $ev->id, 'attendance_day_h' => 'hadir']) }}" aria-describedby="day-h-attendance-{{ $ev->id }}"
                                           class="rounded text-emerald-700 underline decoration-emerald-700/40 underline-offset-2 hover:decoration-current focus-visible:outline focus-visible:outline-2">
                                            <i class="bi bi-check-circle-fill" aria-hidden="true"></i> {{ $ev->day_h_present_guests }} Hadir
                                        </a>
                                        <a href="{{ route('guests.index', ['event_id' => $ev->id, 'attendance_day_h' => 'tidak_hadir']) }}" aria-describedby="day-h-attendance-{{ $ev->id }}"
                                           class="rounded text-rose-700 underline decoration-rose-700/40 underline-offset-2 hover:decoration-current focus-visible:outline focus-visible:outline-2">
                                            <i class="bi bi-x-circle-fill" aria-hidden="true"></i> {{ $ev->total_guests - $ev->day_h_present_guests }} Tidak Hadir
                                        </a>
                                    </dd>
                                </dl>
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
        @php($hasGuestFilters = request()->anyFilled(['search', 'classification_id', 'status', 'attendance_day_h']))
        <div x-data="{
                showFilter: false,
                mobileView: 'table',
                showInvitationSummary: false,
                detailModalOpen: false,
                importModalOpen: false,
                activeGuest: null,
                attendanceForm: null,
                attendanceLabel: '',
                attendanceStatus: '',
                attendanceGuest: '',
                openDetail(guest) {
                    this.activeGuest = guest;
                    this.detailModalOpen = true;
                },
                confirmAttendance(form) {
                    const data = new FormData(form);
                    this.attendanceForm = form;
                    this.attendanceLabel = data.get('type') === 'day_h' ? 'Kehadiran Hari H' : 'Konfirmasi Kehadiran';
                    this.attendanceStatus = data.get('status') === 'hadir' ? 'Hadir' : 'Tidak hadir';
                    this.attendanceGuest = form.dataset.guestName;
                    this.$refs.attendanceDialog.showModal();
                },
                saveAttendance() {
                    const form = this.attendanceForm;
                    this.attendanceForm = null;
                    form?.submit();
                }
             }" class="space-y-2.5 sm:space-y-6">

        <!-- TAMPILAN MOBILE: NAMA KEGIATAN & MENU FILTER / GANTI / TAMBAH -->
        <div class="grid gap-3 rounded-xl border border-slate-200 bg-white p-3 sm:hidden">
            <div>
                <span class="text-xs font-medium text-slate-500">Kegiatan</span>
                <h3 class="break-words text-base font-semibold leading-snug text-slate-900">{{ $currentEvent->title }}</h3>
            </div>
            <div class="flex flex-wrap items-center gap-1.5">
                <!-- Tombol Menu Filter (Di Sebelah Kiri Menu Ganti) -->
                <button @click="showFilter = !showFilter" type="button"
                        :class="showFilter ? 'bg-blue-50 text-blue-700' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                        :aria-expanded="showFilter" aria-controls="guest-filters"
                        class="inline-flex min-h-9 items-center gap-1.5 rounded-lg px-2.5 text-xs font-semibold transition"
                        title="Tampilkan / Sembunyikan Filter">
                    <i class="bi bi-funnel-fill text-[10px]" aria-hidden="true"></i>
                    <span>Filter</span>
                    @if($hasGuestFilters)
                        <span class="h-1.5 w-1.5 rounded-full bg-amber-400" aria-hidden="true"></span>
                        <span class="sr-only">aktif</span>
                    @endif
                </button>

                <!-- Menu Ganti -->
                <a href="{{ route('guests.index') }}" class="inline-flex min-h-9 items-center gap-1.5 rounded-lg bg-slate-100 px-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-200" title="Ganti Kegiatan">
                    <i class="bi bi-arrow-left-right text-[10px]"></i>
                    <span>Ganti</span>
                </a>

                <!-- Menu Import & + Tamu (Superadmin / Koordinator) -->
                @if(auth()->user()->hasRole(['superadmin', 'koordinator']))
                    <button type="button" @click="importModalOpen = true"
                            class="inline-flex min-h-9 items-center gap-1.5 rounded-lg bg-slate-100 px-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-200"
                            title="Import Tamu dari Excel/CSV">
                        <i class="bi bi-file-earmark-arrow-up-fill text-[10px]"></i>
                        <span>Import</span>
                    </button>

                    <a href="{{ route('guests.create', ['event_id' => $currentEvent->id]) }}" class="ml-auto inline-flex min-h-9 items-center gap-1.5 rounded-lg bg-blue-600 px-2.5 text-xs font-semibold text-white hover:bg-blue-700" aria-label="Tambah tamu">
                        <i class="bi bi-plus-lg text-[10px]"></i>
                        <span>Tamu</span>
                    </a>
                @endif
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
                <button @click="showFilter = !showFilter" type="button" :aria-expanded="showFilter" aria-controls="guest-filters"
                        :class="showFilter ? 'bg-white text-slate-900' : 'bg-white/10 text-white hover:bg-white/20'"
                        class="inline-flex min-h-8 items-center gap-1.5 rounded-xl px-3 py-2 text-xs font-bold transition">
                    <i class="bi bi-funnel" aria-hidden="true"></i>
                    <span>Filter</span>
                    @if($hasGuestFilters)
                        <span class="h-1.5 w-1.5 rounded-full bg-amber-400" aria-hidden="true"></span>
                        <span class="sr-only">aktif</span>
                    @endif
                </button>
                <a href="{{ route('guests.index') }}" class="inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-white/10 hover:bg-white/20 text-white rounded-xl text-xs font-bold transition">
                    <i class="bi bi-arrow-left-right"></i>
                    <span>Pilih Kegiatan Lain</span>
                </a>

                @if(auth()->user()->hasRole(['superadmin', 'koordinator']))
                    <button type="button" @click="importModalOpen = true"
                            class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl text-xs font-bold shadow-sm transition">
                        <i class="bi bi-file-earmark-excel-fill text-sm"></i>
                        <span>Import Excel</span>
                    </button>

                    <a href="{{ route('guests.create', ['event_id' => $currentEvent->id]) }}"
                       class="inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-bold shadow-sm transition">
                        <i class="bi bi-person-plus-fill"></i>
                        <span>+ Tambah Tamu</span>
                    </a>
                @endif
            </div>
        </div>

        <form id="guest-filters" method="GET" action="{{ route('guests.index') }}" role="search" aria-label="Pencarian tamu"
              x-show="showFilter" x-cloak
              class="grid gap-3 rounded-xl border border-slate-200 bg-white p-3 sm:rounded-2xl sm:p-4 lg:grid-cols-[minmax(0,2fr)_minmax(0,3fr)] lg:items-start">
            <input type="hidden" name="event_id" value="{{ $currentEvent->id }}">

            <div class="grid min-w-0 gap-1.5">
                <label for="guest-search" class="text-xs font-semibold text-slate-700">Cari tamu</label>
                <div class="flex min-w-0 items-center gap-2">
                    <div class="relative min-w-0 flex-1">
                        <i class="bi bi-search pointer-events-none absolute inset-y-0 left-3 flex items-center text-sm text-slate-500" aria-hidden="true"></i>
                        <input id="guest-search" type="search" name="search" value="{{ request('search') }}"
                               class="min-h-11 w-full rounded-lg border border-slate-300 bg-slate-50 pl-9 pr-2 text-sm text-slate-900 placeholder:text-slate-500 focus:border-blue-600 focus:bg-white focus:outline-none focus:ring-1 focus:ring-blue-600"
                               placeholder="Cari nama atau jabatan">
                    </div>
                    <button type="submit" class="min-h-11 shrink-0 rounded-lg bg-blue-600 px-4 text-sm font-semibold text-white hover:bg-blue-700">Cari</button>
                    @if(request()->filled('search'))
                        <a href="{{ route('guests.index', ['event_id' => $currentEvent->id] + request()->only(['classification_id', 'status', 'attendance_day_h'])) }}"
                           class="inline-flex h-11 w-10 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200"
                           aria-label="Hapus pencarian" title="Hapus pencarian">
                            <i class="bi bi-x-lg text-sm" aria-hidden="true"></i>
                        </a>
                    @endif
                </div>
            </div>

            <div class="grid min-w-0 grid-cols-2 gap-2.5 sm:grid-cols-3">
                <label class="col-span-2 grid min-w-0 content-end gap-1.5 text-xs font-semibold text-slate-700 sm:col-span-1">
                    <span>Klasifikasi</span>
                    <select name="classification_id" onchange="this.form.submit()" class="min-h-11 w-full min-w-0 items-center border px-2.5 text-xs font-medium">
                        <option value="">Semua</option>
                        @foreach($classifications as $c)
                            <option value="{{ $c->id }}" {{ request('classification_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </label>
                <label class="grid min-w-0 content-end gap-1.5 text-xs font-semibold text-slate-700">
                    <span>Konfirmasi Kehadiran</span>
                    <select name="status" onchange="this.form.submit()" class="min-h-11 w-full min-w-0 items-center border px-2.5 text-xs font-medium">
                        <option value="">Semua</option>
                        <option value="hadir" {{ request('status') == 'hadir' ? 'selected' : '' }}>Hadir</option>
                        <option value="tidak_hadir" {{ request('status') == 'tidak_hadir' ? 'selected' : '' }}>Tidak Hadir</option>
                    </select>
                </label>
                <label class="grid min-w-0 content-end gap-1.5 text-xs font-semibold text-slate-700">
                    <span>Kehadiran Hari H</span>
                    <select name="attendance_day_h" onchange="this.form.submit()" class="min-h-11 w-full min-w-0 items-center border px-2.5 text-xs font-medium">
                        <option value="">Semua</option>
                        <option value="hadir" {{ request('attendance_day_h') === 'hadir' ? 'selected' : '' }}>Hadir</option>
                        <option value="tidak_hadir" {{ request('attendance_day_h') === 'tidak_hadir' ? 'selected' : '' }}>Tidak Hadir</option>
                    </select>
                </label>
                @if(request()->anyFilled(['classification_id', 'status', 'attendance_day_h']))
                    <a href="{{ route('guests.index', ['event_id' => $currentEvent->id, 'search' => request('search')]) }}"
                       class="col-span-full justify-self-end rounded-md px-2 py-1 text-xs font-semibold text-blue-700 hover:bg-blue-50">
                        Reset filter
                    </a>
                @endif
            </div>
        </form>

        <div>
            <div class="flex flex-wrap items-center justify-between gap-2 px-0.5">
                <h3 class="text-sm font-semibold text-slate-900 sm:text-base">
                    <button type="button" @click="showInvitationSummary = !showInvitationSummary"
                            :aria-expanded="showInvitationSummary" aria-controls="invitation-summary"
                            class="inline-flex min-h-10 items-center gap-2 rounded-lg px-1.5 hover:bg-slate-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-600">
                        <span>Daftar Tamu</span>
                        <span class="rounded-md bg-slate-200/70 px-1.5 text-xs tabular-nums text-slate-700">{{ $guests->total() }}</span>
                        <i class="bi bi-chevron-down text-xs text-slate-600 motion-safe:transition-transform"
                           :class="{ 'rotate-180': showInvitationSummary }" aria-hidden="true"></i>
                    </button>
                </h3>
                <div class="inline-flex rounded-lg bg-slate-200/70 p-0.5 text-xs font-semibold md:hidden" role="group" aria-label="Tampilan daftar tamu">
                    <button type="button" @click="mobileView = 'table'"
                            :class="mobileView === 'table' ? 'bg-white text-blue-600 shadow-2xs' : 'text-slate-600 hover:text-slate-900'"
                            :aria-pressed="mobileView === 'table'"
                            class="min-h-8 rounded-md px-2.5 transition">
                        <span>Tabel</span>
                    </button>
                    <button type="button" @click="mobileView = 'cards'"
                            :class="mobileView === 'cards' ? 'bg-white text-blue-600 shadow-2xs' : 'text-slate-600 hover:text-slate-900'"
                            :aria-pressed="mobileView === 'cards'"
                            class="min-h-8 rounded-md px-2.5 transition">
                        <span>Kartu</span>
                    </button>
                </div>
            </div>

            <section id="invitation-summary" x-show="showInvitationSummary" x-cloak aria-labelledby="invitation-summary-title"
                     class="mt-2 rounded-xl border border-slate-200 bg-white p-3 sm:p-4">
                <h4 id="invitation-summary-title" class="text-xs font-semibold text-slate-700">Undangan per klasifikasi</h4>
                @if($invitationCounts->isNotEmpty())
                    <dl class="mt-2 flex flex-nowrap gap-1 overflow-x-auto max-[360px]:gap-0.5 sm:gap-2">
                        @foreach($invitationCounts as $invitation)
                            <div class="inline-flex shrink-0 items-center gap-1 whitespace-nowrap rounded-lg border border-slate-200 bg-slate-50 px-1.5 py-1 text-[11px] max-[360px]:px-1 sm:gap-2 sm:px-2.5 sm:py-1.5 sm:text-xs">
                                <dt class="flex items-center gap-1 font-medium text-slate-700 max-[360px]:gap-0.5 sm:gap-1.5">
                                    <span aria-hidden="true" class="h-1.5 w-1.5 shrink-0 rounded-full" style="background-color: {{ $invitation->classification?->color_badge ?? '#64748b' }};"></span>
                                    <span>{{ $invitation->classification?->name ?? 'Tanpa klasifikasi' }}</span>
                                </dt>
                                <dd class="font-semibold tabular-nums text-slate-900">{{ $invitation->invitation_count }}</dd>
                            </div>
                        @endforeach
                    </dl>
                @else
                    <p class="mt-2 text-xs text-slate-600">Belum ada undangan.</p>
                @endif
            </section>
        </div>

        <div class="block space-y-2.5 md:hidden">
            <!-- A. TAMPILAN KARTU BIASA -->
            <div x-show="mobileView === 'cards'" class="space-y-2.5">
                @forelse($guests as $guest)
                    <div x-data="{ openAction: false }" class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden transition hover:shadow-sm">

                        {{-- ── BAGIAN ATAS: Nomor + Nama + Klasifikasi & Status di Bawahnya ── --}}
                        <div class="flex items-start gap-2.5 p-3 pb-2">
                            {{-- Nomor Urut --}}
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-blue-600 text-white font-black text-sm shrink-0 shadow-sm">
                                {{ $guests->firstItem() + $loop->index }}
                            </span>

                            {{-- Nama & Jabatan & Instansi --}}
                            <div class="min-w-0 flex-1">
                                <h4 class="font-black text-slate-900 text-sm leading-tight uppercase">{{ $guest->name }}</h4>
                                <p class="text-[11px] text-slate-600 font-bold uppercase mt-0.5 truncate">
                                    <i class="bi bi-briefcase-fill text-slate-400 mr-1 text-[9px]"></i>{{ $guest->position ?: ($guest->institution ?: '-') }}
                                </p>
                                <div class="flex flex-wrap items-center gap-2 mt-1 text-[10px] text-slate-500 font-medium uppercase">
                                    @if($guest->institution && $guest->position)
                                        <span><i class="bi bi-building mr-0.5 text-slate-400"></i>{{ $guest->institution }}</span>
                                    @endif
                                    @if(filled($guest->seat_number))
                                        <a href="{{ route('guests.seat', $guest) }}" class="rounded bg-indigo-50 px-1.5 py-0.5 font-black text-indigo-700 underline underline-offset-2">
                                            <i class="bi bi-geo-alt-fill mr-0.5" aria-hidden="true"></i><span class="sr-only">Kursi </span>{{ $guest->seat_number }}
                                        </a>
                                    @endif
                                </div>
                            </div>

                            {{-- Sisi Kanan: Klasifikasi, Konfirmasi & Hari H --}}
                            <div class="shrink-0 flex flex-col items-end gap-1 text-right">
                                {{-- Badge Klasifikasi --}}
                                @if($guest->classification)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-black text-white shadow-xs whitespace-nowrap"
                                          style="background-color: {{ $guest->classification->color_badge ?? '#2563eb' }};">
                                        {{ $guest->classification->name }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-400">
                                        -
                                    </span>
                                @endif

                                {{-- Konfirmasi Kehadiran --}}
                                <div class="text-[10px] font-bold">
                                    <span class="block text-[9px] text-slate-600">Konfirmasi Kehadiran</span>
                                    @if($guest->attendance_status === 'hadir')
                                        <span class="font-black text-emerald-600 uppercase">HADIR</span>
                                    @else
                                        <span class="font-black text-rose-600 uppercase">TIDAK HADIR</span>
                                    @endif
                                </div>

                                {{-- Kehadiran Hari H --}}
                                <div class="text-[10px] font-bold">
                                    <span class="block text-[9px] text-slate-600">Kehadiran Hari H</span>
                                    @if(($guest->attendance_day_h ?? 'tidak_hadir') === 'hadir')
                                        <span class="font-black text-emerald-600 uppercase">HADIR</span>
                                    @else
                                        <span class="font-black text-rose-600 uppercase">TIDAK HADIR</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- ── BAGIAN BAWAH: Keterangan + Icon Mata (Toggle Aksi Edit & Hapus) ── --}}
                        <div class="border-t border-slate-100 bg-slate-50/70 px-3 py-2 flex items-center justify-between gap-2">
                            {{-- Keterangan --}}
                            <div class="min-w-0 flex-1">
                                @if($guest->notes)
                                    <p class="text-[11px] text-slate-600 truncate flex items-center gap-1.5">
                                        <i class="bi bi-chat-left-text text-slate-400 shrink-0 text-[10px]"></i>
                                        <span class="truncate">{{ $guest->notes }}</span>
                                    </p>
                                @else
                                    <span class="text-[11px] text-slate-400 italic">Tidak ada keterangan</span>
                                @endif
                            </div>

                            {{-- Icon Mata: Toggle Tampilkan Aksi Edit & Delete --}}
                            <div class="shrink-0">
                                <button @click="openAction = !openAction" type="button"
                                        :class="openAction ? 'bg-blue-600 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:text-blue-600 hover:bg-blue-50'"
                                        class="w-7 h-7 rounded-lg flex items-center justify-center transition"
                                        title="Tampilkan / Sembunyikan Aksi">
                                    <i :class="openAction ? 'bi bi-eye-slash-fill' : 'bi bi-eye-fill'" class="text-xs"></i>
                                </button>
                            </div>
                        </div>

                        {{-- ── PANEL AKSI TERSEMBUNYI (Edit & Hapus) ── --}}
                        <div x-show="openAction"
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 -translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 -translate-y-1"
                             x-cloak
                             class="border-t border-blue-100 bg-blue-50/60 p-2.5 flex items-center justify-between gap-2">
                            <span class="text-[10px] text-slate-500 font-semibold italic">Edit status via menu Edit</span>

                            <div class="flex items-center gap-1.5 ml-auto">
                                <a href="{{ route('guests.edit', $guest) }}"
                                   class="px-2.5 py-1 bg-white hover:bg-indigo-50 text-indigo-600 border border-slate-200 rounded-lg text-[11px] font-bold transition flex items-center gap-1 shadow-2xs"
                                   title="Edit Data Tamu & Status">
                                    <i class="bi bi-pencil-fill text-[10px]"></i>
                                    <span>Edit</span>
                                </a>

                                @if(auth()->user()->hasRole(['superadmin', 'koordinator']))
                                    <form action="{{ route('guests.destroy', $guest) }}" method="POST"
                                          onsubmit="return confirm('Hapus tamu {{ $guest->name }}?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-2.5 py-1 bg-white hover:bg-rose-50 text-rose-600 border border-slate-200 rounded-lg text-[11px] font-bold transition flex items-center gap-1 shadow-2xs"
                                                title="Hapus Tamu">
                                            <i class="bi bi-trash3-fill text-[10px]"></i>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>

                    </div>
                @empty
                    <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center">
                        <i class="bi bi-people text-5xl mb-3 block text-slate-200"></i>
                        <p class="text-sm font-semibold text-slate-600">Belum ada data tamu.</p>
                        @if(auth()->user()->hasRole(['superadmin', 'koordinator']))
                            <p class="text-xs text-slate-400 mt-1">Klik tombol "+ Tamu" di atas untuk menambahkan.</p>
                        @endif
                    </div>
                @endforelse
            </div>

            <!-- B. TAMPILAN TABEL MOBILE -->
            <div x-show="mobileView === 'table'" x-cloak class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <table class="w-full table-fixed text-left">
                    <thead class="bg-slate-800 text-[10px] font-semibold text-white">
                        <tr>
                            <th scope="col" class="py-3 pl-3 pr-2">Tamu</th>
                            <th scope="col" class="w-[4.25rem] py-3 text-center leading-tight">Konfirmasi<br>Kehadiran</th>
                            <th scope="col" class="w-16 py-3 text-center leading-tight">Kehadiran<br>Hari H</th>
                            <th scope="col" class="w-10"><span class="sr-only">Detail</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-300">
                        @forelse($guests as $guest)
                            <tr class="even:bg-slate-50/60">
                                <th scope="row" class="py-3 pl-3 pr-2 align-middle font-normal">
                                    <span class="block break-words text-xs font-bold leading-snug text-slate-900">
                                        {{ $guest->name }}
                                    </span>
                                    <span class="mt-0.5 block break-words text-[10px] leading-snug text-slate-600">
                                        {{ $guest->position ?: ($guest->institution ?: '-') }}
                                    </span>
                                    @if($guest->classification || filled($guest->seat_number))
                                        <div class="mt-2 flex flex-wrap items-center gap-x-2 gap-y-1 text-[10px] leading-snug text-slate-600">
                                            @if($guest->classification)
                                                <span class="inline-flex min-w-0 items-center gap-1.5 rounded-full bg-slate-100 px-2 py-0.5 font-semibold text-slate-700">
                                                    <span class="h-1.5 w-1.5 shrink-0 rounded-full" style="background-color: {{ $guest->classification->color_badge ?? '#2563eb' }};" aria-hidden="true"></span>
                                                    <span class="min-w-0 break-words">{{ $guest->classification->name }}</span>
                                                </span>
                                            @endif
                                            @if(filled($guest->seat_number))
                                                <a href="{{ route('guests.seat', $guest) }}" class="inline-flex min-w-0 items-center gap-1 text-blue-700 underline underline-offset-2">
                                                    <i class="bi bi-geo-alt shrink-0" aria-hidden="true"></i>
                                                    <span class="min-w-0 break-words"><span class="sr-only">Kursi </span>{{ $guest->seat_number }}</span>
                                                </a>
                                            @endif
                                        </div>
                                    @endif
                                </th>

                                <!-- 4. Konfirmasi Kehadiran (Bisa Diklik Ubah oleh Superadmin, Koordinator, dan Anggota) -->
                                <td class="text-center align-middle">
                                    <form action="{{ route('guests.mark', $guest) }}" method="POST" class="inline"
                                          data-guest-name="{{ $guest->name }}" @submit.prevent="confirmAttendance($event.currentTarget)">
                                        @csrf
                                        <input type="hidden" name="type" value="konfirmasi">
                                        <input type="hidden" name="status" value="{{ $guest->attendance_status === 'hadir' ? 'tidak_hadir' : 'hadir' }}">
                                        <button type="submit"
                                                title="Klik untuk ubah Konfirmasi Kehadiran"
                                                class="group inline-flex min-h-11 w-full items-center justify-center rounded-lg focus-visible:outline focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-blue-600">
                                            <span class="mx-0.5 inline-flex items-center gap-0.5 rounded-xl px-1 py-1 text-[10px] font-semibold leading-tight transition {{ $guest->attendance_status === 'hadir' ? 'bg-emerald-50 text-emerald-800 group-hover:bg-emerald-100' : 'bg-rose-50 text-rose-800 group-hover:bg-rose-100' }}">
                                                <i class="bi shrink-0 {{ $guest->attendance_status === 'hadir' ? 'bi-check2' : 'bi-x' }}" aria-hidden="true"></i>
                                                <span>{{ $guest->attendance_status === 'hadir' ? 'Hadir' : 'Tidak hadir' }}</span>
                                            </span>
                                        </button>
                                    </form>
                                </td>

                                <!-- 5. Kehadiran Hari H (Bisa Diklik Ubah oleh Superadmin, Koordinator, dan Anggota) -->
                                <td class="text-center align-middle">
                                    <form action="{{ route('guests.mark', $guest) }}" method="POST" class="inline"
                                          data-guest-name="{{ $guest->name }}" @submit.prevent="confirmAttendance($event.currentTarget)">
                                        @csrf
                                        <input type="hidden" name="type" value="day_h">
                                        <input type="hidden" name="status" value="{{ ($guest->attendance_day_h ?? 'tidak_hadir') === 'hadir' ? 'tidak_hadir' : 'hadir' }}">
                                        <button type="submit"
                                                title="Klik untuk ubah Kehadiran Hari H"
                                                class="group inline-flex min-h-11 w-full items-center justify-center rounded-lg focus-visible:outline focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-blue-600">
                                            <span class="mx-0.5 inline-flex items-center gap-0.5 rounded-xl px-1 py-1 text-[10px] font-semibold leading-tight transition {{ ($guest->attendance_day_h ?? 'tidak_hadir') === 'hadir' ? 'bg-emerald-50 text-emerald-800 group-hover:bg-emerald-100' : 'bg-rose-50 text-rose-800 group-hover:bg-rose-100' }}">
                                                <i class="bi shrink-0 {{ ($guest->attendance_day_h ?? 'tidak_hadir') === 'hadir' ? 'bi-check2' : 'bi-x' }}" aria-hidden="true"></i>
                                                <span>{{ ($guest->attendance_day_h ?? 'tidak_hadir') === 'hadir' ? 'Hadir' : 'Tidak hadir' }}</span>
                                            </span>
                                        </button>
                                    </form>
                                </td>

                                <td class="text-center align-middle">
                                    <button type="button"
                                            @click="openDetail({
                                                no: '{{ $guests->firstItem() + $loop->index }}',
                                                id: '{{ $guest->id }}',
                                                name: '{{ addslashes($guest->name) }}',
                                                position: '{{ addslashes($guest->position ?: ($guest->institution ?: '-')) }}',
                                                institution: '{{ addslashes($guest->institution ?? '-') }}',
                                                classification: '{{ addslashes($guest->classification?->name ?? '-') }}',
                                                seatNumber: @js($guest->seat_number),
                                                seatUrl: @js(route('guests.seat', $guest)),
                                                status: '{{ $guest->attendance_status }}',
                                                attendanceDayH: '{{ $guest->attendance_day_h ?? 'tidak_hadir' }}',
                                                notes: '{{ addslashes($guest->notes ?? '-') }}',
                                                markUrl: '{{ route('guests.mark', $guest) }}',
                                                editUrl: '{{ route('guests.edit', $guest) }}',
                                                deleteUrl: '{{ route('guests.destroy', $guest) }}'
                                            })"
                                            class="group inline-flex h-11 w-full items-center justify-center rounded-lg text-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-blue-600"
                                            aria-label="Lihat detail tamu {{ $guest->name }}">
                                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-blue-50 transition group-hover:bg-blue-100">
                                            <i class="bi bi-chevron-right text-[10px]" aria-hidden="true"></i>
                                        </span>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-6 text-center text-[11px] text-slate-500">Belum ada data tamu.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Mobile -->
            @if($guests->hasPages())
                <div class="pt-2">{{ $guests->links() }}</div>
            @endif
        </div>

        <!-- ============================================== -->
        <!-- 2. TAMPILAN DESKTOP: TABEL RESMI BERGARIS      -->
        <!-- Sesuai Format: NO | NAMA | JABATAN |           -->
        <!-- KLASIFIKASI | INSTANSI | KONFIRMASI KEHADIRAN |-->
        <!-- KEHADIRAN HARI H | POSISI TEMPAT DUDUK |       -->
        <!-- KETERANGAN | AKSI                              -->
        <!-- ============================================== -->
        <div class="hidden md:block bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden p-5 sm:p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-[11px] leading-4 text-slate-800 border-collapse border border-slate-300">
                    <thead class="bg-slate-100 text-slate-900 uppercase font-black tracking-wider text-[10px]">
                        <tr>
                            <th class="border border-slate-300 px-2 py-3 text-center w-10 font-black">NO</th>
                            <th class="border border-slate-300 px-3 py-3 font-black">NAMA</th>
                            <th class="border border-slate-300 px-3 py-3 font-black">JABATAN</th>
                            <th class="border border-slate-300 px-2 py-3 text-center w-24 font-black">KLASIFIKASI</th>
                            <th class="border border-slate-300 px-3 py-3 font-black">INSTANSI</th>
                            <th class="border border-slate-300 px-2 py-3 text-center w-36 font-black">KONFIRMASI KEHADIRAN</th>
                            <th class="border border-slate-300 px-2 py-3 text-center w-36 font-black">KEHADIRAN HARI H</th>
                            <th class="border border-slate-300 px-2 py-3 text-center w-32 font-black">POSISI TEMPAT DUDUK</th>
                            <th class="border border-slate-300 px-3 py-3 font-black">KETERANGAN</th>
                            <th class="border border-slate-300 px-2 py-3 text-center w-24 font-black">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($guests as $guest)
                            <tr class="hover:bg-slate-50 transition">
                                <!-- 1. NO -->
                                <td class="border border-slate-300 px-2 py-2.5 text-center font-bold text-slate-800">
                                    {{ $guests->firstItem() + $loop->index }}
                                </td>

                                <!-- 2. NAMA -->
                                <td class="border border-slate-300 px-3 py-2.5 text-slate-900 uppercase font-bold">
                                    {{ $guest->name }}
                                </td>

                                <!-- 3. JABATAN -->
                                <td class="border border-slate-300 px-3 py-2.5 text-slate-700 uppercase">
                                    {{ $guest->position ?: ($guest->institution ?: '-') }}
                                </td>

                                <!-- 4. KLASIFIKASI -->
                                <td class="border border-slate-300 px-2 py-2.5 text-center font-bold text-slate-800 uppercase whitespace-nowrap">
                                    @if($guest->classification)
                                        <span class="inline-block px-1.5 py-0.5 rounded text-[9px] font-black text-white shadow-2xs"
                                              style="background-color: {{ $guest->classification->color_badge ?? '#2563eb' }};">
                                            {{ $guest->classification->name }}
                                        </span>
                                    @else
                                        <span class="text-slate-400 font-semibold">-</span>
                                    @endif
                                </td>

                                <!-- 5. INSTANSI -->
                                <td class="border border-slate-300 px-3 py-2.5 text-slate-700 uppercase">
                                    {{ $guest->institution ?: '-' }}
                                </td>

                                <!-- 6. KONFIRMASI KEHADIRAN (Akses Ubah untuk Superadmin, Koordinator, dan Anggota) -->
                                <td class="border border-slate-300 px-2 py-2.5 text-center whitespace-nowrap">
                                    <form action="{{ route('guests.mark', $guest) }}" method="POST" class="inline"
                                          data-guest-name="{{ $guest->name }}" @submit.prevent="confirmAttendance($event.currentTarget)">
                                        @csrf
                                        <input type="hidden" name="type" value="konfirmasi">
                                        <input type="hidden" name="status" value="{{ $guest->attendance_status === 'hadir' ? 'tidak_hadir' : 'hadir' }}">
                                        <button type="submit"
                                                title="Klik untuk ubah Konfirmasi Kehadiran"
                                                class="px-2 py-1 rounded text-[10px] font-bold uppercase transition hover:opacity-80 {{ $guest->attendance_status === 'hadir' ? 'text-emerald-700 bg-emerald-50 hover:bg-emerald-100' : 'text-rose-700 bg-rose-50 hover:bg-rose-100' }}">
                                            {{ $guest->attendance_status === 'hadir' ? 'HADIR' : 'TIDAK HADIR' }}
                                        </button>
                                    </form>
                                </td>

                                <!-- 7. KEHADIRAN HARI H (Akses Ubah untuk Superadmin, Koordinator, dan Anggota) -->
                                <td class="border border-slate-300 px-2 py-2.5 text-center whitespace-nowrap">
                                    <form action="{{ route('guests.mark', $guest) }}" method="POST" class="inline"
                                          data-guest-name="{{ $guest->name }}" @submit.prevent="confirmAttendance($event.currentTarget)">
                                        @csrf
                                        <input type="hidden" name="type" value="day_h">
                                        <input type="hidden" name="status" value="{{ ($guest->attendance_day_h ?? 'tidak_hadir') === 'hadir' ? 'tidak_hadir' : 'hadir' }}">
                                        <button type="submit"
                                                title="Klik untuk ubah Kehadiran Hari H"
                                                class="px-2 py-1 rounded text-[10px] font-bold uppercase transition hover:opacity-80 {{ ($guest->attendance_day_h ?? 'tidak_hadir') === 'hadir' ? 'text-emerald-700 bg-emerald-50 hover:bg-emerald-100' : 'text-rose-700 bg-rose-50 hover:bg-rose-100' }}">
                                            {{ ($guest->attendance_day_h ?? 'tidak_hadir') === 'hadir' ? 'HADIR' : 'TIDAK HADIR' }}
                                        </button>
                                    </form>
                                </td>

                                <!-- 8. POSISI TEMPAT DUDUK -->
                                <td class="border border-slate-300 px-2 py-2.5 text-center font-bold text-slate-800 uppercase whitespace-nowrap">
                                    @if(filled($guest->seat_number))
                                        <a href="{{ route('guests.seat', $guest) }}" class="inline-flex items-center gap-1 text-blue-700 underline underline-offset-2">
                                            <i class="bi bi-geo-alt" aria-hidden="true"></i><span class="sr-only">Kursi </span>{{ $guest->seat_number }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>

                                <!-- 9. KETERANGAN -->
                                <td class="border border-slate-300 px-3 py-2.5 text-slate-700">
                                    {{ $guest->notes ?: '-' }}
                                </td>

                                <!-- 10. AKSI -->
                                <td class="border border-slate-300 px-2 py-2 whitespace-nowrap text-center">
                                    <div class="inline-flex items-center justify-center gap-1.5">
                                        <a href="{{ route('guests.edit', $guest) }}"
                                           class="w-7 h-7 flex items-center justify-center bg-indigo-50 hover:bg-indigo-100 text-indigo-600 rounded-lg transition text-sm"
                                           title="Edit Tamu">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        @if(auth()->user()->hasRole(['superadmin', 'koordinator']))
                                            <form action="{{ route('guests.destroy', $guest) }}" method="POST" onsubmit="return confirm('Hapus tamu {{ $guest->name }}?')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="w-7 h-7 flex items-center justify-center bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg transition text-sm"
                                                        title="Hapus Tamu">
                                                    <i class="bi bi-trash3"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="border border-slate-300 px-6 py-12 text-center text-slate-400">
                                    <i class="bi bi-people text-4xl mb-2 block text-slate-300"></i>
                                    <p class="text-xs font-semibold text-slate-600">Belum ada data tamu untuk kegiatan ini.</p>
                                    @if(auth()->user()->hasRole(['superadmin', 'koordinator']))
                                        <p class="mt-1 text-slate-400">Klik tombol "+ Tambah Tamu" di kanan atas untuk menambahkan data tamu.</p>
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

        <!-- ============================================== -->
        <!-- 3. MODAL DETAIL TAMU (UNTUK TAMPILAN TABEL HP) -->
        <!-- ============================================== -->
        <div x-show="detailModalOpen"
             @click.self="detailModalOpen = false"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4"
             x-cloak>
            
            <div class="bg-white rounded-2xl max-w-sm w-full p-4 sm:p-5 shadow-2xl border border-slate-200 space-y-3.5">
                
                <div class="flex items-start justify-between gap-2 pb-2.5 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <span class="w-7 h-7 rounded-lg bg-blue-600 text-white font-black text-xs flex items-center justify-center"
                              x-text="activeGuest ? activeGuest.no : ''"></span>
                        <h4 class="font-bold text-slate-900 text-sm">Detail Informasi Tamu</h4>
                    </div>
                    <button type="button" @click="detailModalOpen = false" class="text-slate-400 hover:text-slate-600 p-1">
                        <i class="bi bi-x-lg text-sm"></i>
                    </button>
                </div>

                <div class="space-y-2 text-xs">
                    <div class="bg-slate-50 p-2.5 rounded-xl border border-slate-100 space-y-0.5">
                        <span class="text-[10px] font-bold uppercase text-slate-400">Nama Tamu</span>
                        <p class="font-black text-slate-900 text-sm uppercase" x-text="activeGuest ? activeGuest.name : ''"></p>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <div class="bg-slate-50 p-2.5 rounded-xl border border-slate-100 space-y-0.5">
                            <span class="text-[10px] font-bold uppercase text-slate-400">Jabatan</span>
                            <p class="font-bold text-slate-800 uppercase truncate" x-text="activeGuest ? activeGuest.position : ''"></p>
                        </div>
                        <div class="bg-slate-50 p-2.5 rounded-xl border border-slate-100 space-y-0.5">
                            <span class="text-[10px] font-bold uppercase text-slate-400">Klasifikasi</span>
                            <p class="font-bold text-slate-800 uppercase truncate" x-text="activeGuest ? activeGuest.classification : ''"></p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <div class="bg-slate-50 p-2.5 rounded-xl border border-slate-100 space-y-0.5">
                            <span class="text-[10px] font-bold uppercase text-slate-400">Instansi</span>
                            <p class="font-bold text-slate-800 uppercase truncate" x-text="activeGuest ? activeGuest.institution : ''"></p>
                        </div>
                        <div class="bg-slate-50 p-2.5 rounded-xl border border-slate-100 space-y-0.5">
                            <span class="text-[10px] font-bold uppercase text-slate-400">Posisi Duduk</span>
                            <a x-show="activeGuest?.seatNumber" :href="activeGuest?.seatUrl" x-text="activeGuest?.seatNumber"
                               class="block truncate font-bold uppercase text-blue-700 underline underline-offset-2"></a>
                            <span x-show="!activeGuest?.seatNumber">-</span>
                        </div>
                    </div>

                    <!-- Akses Ubah Status Kehadiran Cepat di Modal (Untuk Anggota, Koordinator, Superadmin) -->
                    <div class="bg-slate-50 p-2.5 rounded-xl border border-slate-100 space-y-2">
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-[10px] font-bold uppercase text-slate-400 block">Konfirmasi Kehadiran</span>
                                <span class="font-black text-xs uppercase"
                                      :class="activeGuest && activeGuest.status === 'hadir' ? 'text-emerald-700' : 'text-rose-700'"
                                      x-text="activeGuest && activeGuest.status === 'hadir' ? 'HADIR' : 'TIDAK HADIR'"></span>
                            </div>
                            <form :action="activeGuest ? activeGuest.markUrl : '#'" method="POST" class="inline"
                                  :data-guest-name="activeGuest?.name" @submit.prevent="confirmAttendance($event.currentTarget)">
                                @csrf
                                <input type="hidden" name="type" value="konfirmasi">
                                <input type="hidden" name="status" :value="activeGuest && activeGuest.status === 'hadir' ? 'tidak_hadir' : 'hadir'">
                                <button type="submit"
                                        class="px-2 py-1 rounded-lg text-[10px] font-bold bg-white border border-slate-300 hover:bg-slate-100 transition shadow-2xs">
                                    Ubah Status
                                </button>
                            </form>
                        </div>

                        <div class="border-t border-slate-200/60 pt-2 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] font-bold uppercase text-slate-400 block">Kehadiran Hari H</span>
                                <span class="font-black text-xs uppercase"
                                      :class="activeGuest && activeGuest.attendanceDayH === 'hadir' ? 'text-emerald-700' : 'text-rose-700'"
                                      x-text="activeGuest && activeGuest.attendanceDayH === 'hadir' ? 'HADIR' : 'TIDAK HADIR'"></span>
                            </div>
                            <form :action="activeGuest ? activeGuest.markUrl : '#'" method="POST" class="inline"
                                  :data-guest-name="activeGuest?.name" @submit.prevent="confirmAttendance($event.currentTarget)">
                                @csrf
                                <input type="hidden" name="type" value="day_h">
                                <input type="hidden" name="status" :value="activeGuest && activeGuest.attendanceDayH === 'hadir' ? 'tidak_hadir' : 'hadir'">
                                <button type="submit"
                                        class="px-2 py-1 rounded-lg text-[10px] font-bold bg-white border border-slate-300 hover:bg-slate-100 transition shadow-2xs">
                                    Ubah Hari H
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="bg-slate-50 p-2.5 rounded-xl border border-slate-100 space-y-0.5">
                        <span class="text-[10px] font-bold uppercase text-slate-400">Keterangan</span>
                        <p class="text-slate-700" x-text="activeGuest && activeGuest.notes ? activeGuest.notes : '-'"></p>
                    </div>
                </div>

                <div class="pt-2 border-t border-slate-100 flex items-center justify-between gap-2">
                    <button type="button" @click="detailModalOpen = false"
                            class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition">
                        Tutup
                    </button>

                    <div class="flex items-center gap-1.5">
                        <a :href="activeGuest ? activeGuest.editUrl : '#'"
                           class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center gap-1">
                            <i class="bi bi-pencil-square text-xs"></i>
                            <span>Edit</span>
                        </a>

                        @if(auth()->user()->hasRole(['superadmin', 'koordinator']))
                            <form :action="activeGuest ? activeGuest.deleteUrl : '#'" method="POST"
                                  onsubmit="return confirm('Hapus tamu ini?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs rounded-xl transition flex items-center gap-1">
                                    <i class="bi bi-trash3 text-xs"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

            </div>
        </div>

        <dialog x-ref="attendanceDialog"
                @close="attendanceForm = null"
                aria-labelledby="attendance-dialog-title" aria-describedby="attendance-dialog-description"
                class="fixed inset-0 !m-auto max-h-[calc(100%-2rem)] w-[calc(100%-2rem)] max-w-xs overflow-y-auto rounded-xl border border-slate-200 bg-white p-5 text-slate-900 shadow-xl backdrop:bg-slate-900/50">
            <h2 id="attendance-dialog-title" class="text-base font-semibold">Ubah status kehadiran?</h2>
            <p id="attendance-dialog-description" class="mt-2 break-words text-sm leading-5 text-slate-600">
                <strong class="block font-semibold text-slate-800" x-text="attendanceGuest"></strong>
                <span x-text="attendanceLabel"></span> menjadi <strong class="font-semibold text-slate-800" x-text="attendanceStatus"></strong>.
            </p>
            <div class="mt-4 flex flex-wrap justify-end gap-2">
                <button type="button" autofocus @click="$refs.attendanceDialog.close()"
                        class="min-h-11 rounded-lg px-3 text-sm font-semibold text-slate-700 hover:bg-slate-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                    Batal
                </button>
                <button type="button" @click="saveAttendance()" :disabled="!attendanceForm"
                        class="min-h-11 rounded-lg bg-blue-600 px-4 text-sm font-semibold text-white hover:bg-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 disabled:opacity-60">
                    Simpan
                </button>
            </div>
        </dialog>

        <!-- ============================================== -->
        <!-- 4. MODAL IMPORT DATA TAMU DARI EXCEL / CSV     -->
        <!-- ============================================== -->
        @if(auth()->user()->hasRole(['superadmin', 'koordinator']))
            <div x-show="importModalOpen"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4"
                 x-cloak>

                <div @click.away="importModalOpen = false"
                     class="bg-white rounded-2xl max-w-xl w-full p-4 sm:p-6 shadow-2xl border border-slate-200 space-y-4">

                    <!-- Header Modal -->
                    <div class="flex items-start justify-between gap-3 pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2.5">
                            <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg border border-emerald-200 shrink-0">
                                <i class="bi bi-file-earmark-excel-fill"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900 text-sm sm:text-base">Import Data Tamu Excel</h4>
                                <p class="text-[11px] text-slate-500">Kegiatan: <span class="font-bold text-slate-700">{{ $currentEvent->title }}</span></p>
                            </div>
                        </div>
                        <button type="button" @click="importModalOpen = false" class="text-slate-400 hover:text-slate-600 p-1">
                            <i class="bi bi-x-lg text-sm"></i>
                        </button>
                    </div>

                    <!-- Bagian 1: Download Template Resmi -->
                    <div class="bg-gradient-to-r from-emerald-50 to-teal-50 border border-emerald-200 p-3 sm:p-3.5 rounded-xl space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <h5 class="text-xs font-bold text-emerald-900 flex items-center gap-1.5">
                                    <i class="bi bi-info-circle-fill text-emerald-600"></i>
                                    <span>Langkah 1: Download Template Excel (.xls)</span>
                                </h5>
                                <p class="text-[11px] text-emerald-800/90 mt-0.5">
                                    Unduh template Excel resmi yang sudah disesuaikan dengan contoh format terbaru:
                                </p>
                            </div>
                            <a href="{{ route('guests.template.excel') }}"
                               class="shrink-0 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-lg shadow-xs transition flex items-center gap-1.5">
                                <i class="bi bi-file-earmark-excel-fill text-xs"></i>
                                <span>Download .XLS</span>
                            </a>
                        </div>

                        <!-- Contoh Format Isian -->
                        <div class="bg-white/90 p-2 sm:p-2.5 rounded-lg border border-emerald-200 text-[10px]">
                            <span class="font-black text-slate-700 uppercase tracking-wider block mb-1">Contoh Isian di Template:</span>
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse border border-slate-200 whitespace-nowrap">
                                    <thead class="bg-emerald-100/70 font-bold text-slate-800 text-[8px] uppercase">
                                        <tr>
                                            <th class="p-1 border border-slate-200">NO</th>
                                            <th class="p-1 border border-slate-200">NAMA *</th>
                                            <th class="p-1 border border-slate-200">JABATAN</th>
                                            <th class="p-1 border border-slate-200">KLASIFIKASI</th>
                                            <th class="p-1 border border-slate-200">INSTANSI</th>
                                            <th class="p-1 border border-slate-200">KONFIRMASI KEHADIRAN</th>
                                            <th class="p-1 border border-slate-200">KEHADIRAN HARI H</th>
                                            <th class="p-1 border border-slate-200">POSISI TEMPAT DUDUK</th>
                                            <th class="p-1 border border-slate-200">KETERANGAN</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-slate-600 text-[8px]">
                                        <tr class="border-b border-slate-100">
                                            <td class="p-1 border border-slate-200 text-center font-bold">1</td>
                                            <td class="p-1 border border-slate-200 font-bold text-slate-800">ZULFIKRI</td>
                                            <td class="p-1 border border-slate-200">BA BAG BEKUM</td>
                                            <td class="p-1 border border-slate-200 font-bold">TK 4</td>
                                            <td class="p-1 border border-slate-200">POLDA NTB</td>
                                            <td class="p-1 border border-slate-200 font-bold text-emerald-700">HADIR</td>
                                            <td class="p-1 border border-slate-200 font-bold text-emerald-700">HADIR</td>
                                            <td class="p-1 border border-slate-200 font-bold">TK4 (2)</td>
                                            <td class="p-1 border border-slate-200">HADIR LANGSUNG</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <p class="text-[10px] text-slate-500 mt-1.5 leading-snug">
                                <i class="bi bi-check-circle-fill text-emerald-600 mr-0.5"></i> Kolom <strong>NAMA</strong> wajib diisi. Status kehadiran diisi <code>HADIR</code> atau <code>TIDAK HADIR</code>.
                            </p>
                        </div>
                    </div>

                    <!-- Bagian 2: Upload File -->
                    <form action="{{ route('guests.import.excel') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5">
                        @csrf
                        <input type="hidden" name="event_id" value="{{ $currentEvent->id }}">

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                                <i class="bi bi-upload text-blue-600"></i>
                                <span>Langkah 2: Pilih File Template yang Sudah Diisi</span>
                            </label>
                            <input type="file" name="file" required accept=".csv,.xls,.xlsx,text/csv,application/vnd.ms-excel"
                                   class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-700 file:mr-3 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-600 file:text-white hover:file:bg-blue-700 focus:outline-none transition">
                            <p class="text-[10px] text-slate-400 mt-1">Format file: <strong>.xls</strong> atau <strong>.csv</strong> (Maksimal 5 MB)</p>
                        </div>

                        <!-- Tombol Batal & Upload -->
                        <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                            <button type="button" @click="importModalOpen = false"
                                    class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition">
                                Batal
                            </button>
                            <button type="submit"
                                    class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center gap-1.5">
                                <i class="bi bi-cloud-arrow-up-fill text-xs"></i>
                                <span>Upload & Import Data</span>
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        @endif
        </div>
    @endif

</div>
@endsection
