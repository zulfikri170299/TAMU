@extends('layouts.app', ['headerTitle' => 'Kelola Nama Kegiatan'])

@section('content')
<div class="space-y-4 sm:space-y-6">

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3.5 bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h3 class="text-base sm:text-lg font-bold text-slate-800 flex items-center gap-2">
                <i class="bi bi-calendar2-event-fill text-indigo-600"></i>
                <span>Daftar Nama Kegiatan (Acara)</span>
            </h3>
            <p class="text-xs text-slate-500 mt-0.5">
                Pilih kegiatan yang sedang berlangsung untuk mengelola data tamu.
            </p>
        </div>

        <a href="{{ route('events.create') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-sm transition shrink-0">
            <i class="bi bi-calendar-plus-fill"></i>
            <span>+ Tambah Nama Kegiatan Baru</span>
        </a>
    </div>

    <!-- Events Grid Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
        @forelse($events as $event)
            <div class="bg-white rounded-2xl border {{ $event->is_active ? 'border-blue-400 ring-2 ring-blue-100 shadow-md' : 'border-slate-200 shadow-xs' }} p-4 sm:p-6 flex flex-col justify-between transition hover:shadow-md space-y-4">
                <div>
                    <!-- Header with status badge -->
                    <div class="flex items-start justify-between gap-2.5 mb-2.5">
                        <div class="flex items-center gap-2">
                            @if($event->is_active)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] sm:text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                    <span>Sedang Berlangsung (Aktif)</span>
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] sm:text-[11px] font-semibold bg-slate-100 text-slate-600">
                                    Arsip / Nonaktif
                                </span>
                            @endif
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center gap-1 shrink-0">
                            <a href="{{ route('events.edit', $event) }}" class="p-1.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit Kegiatan">
                                <i class="bi bi-pencil-square text-sm sm:text-base"></i>
                            </a>

                            <form action="{{ route('events.destroy', $event) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kegiatan ini beserta seluruh daftar tamunya?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Hapus Kegiatan">
                                    <i class="bi bi-trash3 text-sm sm:text-base"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Event Title -->
                    <h4 class="text-base sm:text-lg font-black text-slate-900 leading-snug break-words">{{ $event->title }}</h4>

                    <!-- Meta info (Date & Location) -->
                    <div class="mt-2.5 space-y-1 text-xs text-slate-500">
                        <div class="flex items-center gap-2">
                            <i class="bi bi-calendar3 text-indigo-500 shrink-0"></i>
                            <span class="font-semibold text-slate-700 truncate">{{ $event->event_date ? $event->event_date->isoFormat('dddd, D MMMM Y') : 'Waktu belum diatur' }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="bi bi-geo-alt-fill text-rose-500 shrink-0"></i>
                            <span class="truncate">{{ $event->location ?? 'Tempat belum ditentukan' }}</span>
                        </div>
                    </div>

                    @if($event->description)
                        <p class="mt-3 text-xs text-slate-600 line-clamp-2 bg-slate-50 p-2.5 rounded-xl border border-slate-100">{{ $event->description }}</p>
                    @endif
                </div>

                <!-- Footer Summary & Actions -->
                <div class="pt-3 border-t border-slate-100">
                    <div class="grid grid-cols-3 gap-2 text-center text-xs mb-3">
                        <div class="p-2 bg-slate-50 rounded-xl">
                            <span class="text-[9px] sm:text-[10px] uppercase font-bold text-slate-400 block">Total Tamu</span>
                            <span class="font-black text-slate-800 text-xs sm:text-sm">{{ $event->total_guests }}</span>
                        </div>
                        <div class="p-2 bg-emerald-50 rounded-xl">
                            <span class="text-[9px] sm:text-[10px] uppercase font-bold text-emerald-600 block">Hadir</span>
                            <span class="font-black text-emerald-700 text-xs sm:text-sm">{{ $event->present_guests }}</span>
                        </div>
                        <div class="p-2 bg-rose-50 rounded-xl">
                            <span class="text-[9px] sm:text-[10px] uppercase font-bold text-rose-600 block">Tidak Hadir</span>
                            <span class="font-black text-rose-700 text-xs sm:text-sm">{{ $event->absent_guests }}</span>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                        <!-- Open Guests for this event -->
                        <a href="{{ route('guests.index', ['event_id' => $event->id]) }}" class="flex-1 py-2.5 px-3 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center justify-center gap-1.5">
                            <i class="bi bi-people-fill"></i>
                            <span>Kelola Tamu Kegiatan Ini</span>
                        </a>

                        @if(!$event->is_active)
                            <form action="{{ route('events.activate', $event) }}" method="POST" class="shrink-0">
                                @csrf
                                <button type="submit" class="w-full sm:w-auto py-2.5 px-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition flex items-center justify-center gap-1" title="Jadikan Kegiatan Aktif">
                                    <i class="bi bi-check-circle"></i>
                                    <span>Aktifkan</span>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-8 sm:p-12 text-center text-slate-400">
                <i class="bi bi-calendar-x text-4xl sm:text-5xl mb-3 block text-slate-300"></i>
                <h4 class="text-base font-bold text-slate-700">Belum Ada Nama Kegiatan</h4>
                <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">Tambahkan nama kegiatan terlebih dahulu agar data tamu dapat dikelompokkan sesuai acara.</p>
                <div class="mt-4">
                    <a href="{{ route('events.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-blue-600 text-white font-bold text-xs rounded-xl shadow transition">
                        <i class="bi bi-plus-lg"></i>
                        <span>+ Buat Kegiatan Pertama</span>
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    @if($events->hasPages())
        <div class="bg-white p-4 rounded-2xl border border-slate-200">
            {{ $events->links() }}
        </div>
    @endif

</div>
@endsection
