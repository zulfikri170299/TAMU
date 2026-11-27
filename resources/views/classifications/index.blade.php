@extends('layouts.app', ['headerTitle' => 'Kelola Klasifikasi Tempat Duduk'])

@section('content')
<div class="space-y-4 sm:space-y-6">

    <!-- Page Header & Action -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3.5 bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h3 class="text-base sm:text-lg font-bold text-slate-800 flex items-center gap-2">
                <i class="bi bi-diagram-3-fill text-amber-500"></i>
                <span>Master Klasifikasi Tempat Duduk</span>
            </h3>
            <p class="text-xs text-slate-500 mt-0.5">
                Setiap kegiatan memiliki daftar klasifikasi tersendiri (seperti VIP, TK 1, TK 2, dll.).
            </p>
        </div>

        <a href="{{ route('classifications.create', ['event_id' => $selectedEventId]) }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-sm transition shrink-0">
            <i class="bi bi-plus-lg"></i>
            <span>+ Tambah Klasifikasi Baru</span>
        </a>
    </div>

    <!-- Filter Kegiatan -->
    <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="flex items-center gap-2 text-xs font-bold text-slate-700">
            <i class="bi bi-funnel-fill text-blue-600"></i>
            <span>Filter Berdasarkan Nama Kegiatan:</span>
        </div>

        <form method="GET" action="{{ route('classifications.index') }}" class="w-full sm:w-auto">
            <select name="event_id" onchange="this.form.submit()"
                    class="w-full sm:w-auto px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                <option value="all" {{ ($selectedEventId === 'all' || !$selectedEventId) ? 'selected' : '' }}>Semua Kegiatan</option>
                @foreach($events as $ev)
                    <option value="{{ $ev->id }}" {{ $selectedEventId == $ev->id ? 'selected' : '' }}>
                        {{ $ev->title }} {{ $ev->is_active ? '★ (Aktif)' : '' }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    <!-- TAMPILAN MOBILE: KARTU KLASIFIKASI RESPONSIF -->
    <div class="block md:hidden space-y-3">
        @forelse($classifications as $c)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-4 space-y-2.5">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="w-3.5 h-3.5 rounded-full ring-2 ring-slate-200 shrink-0" style="background-color: {{ $c->color_badge }};"></span>
                        <h4 class="font-black text-slate-800 text-sm truncate">{{ $c->name }}</h4>
                    </div>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-black text-white shrink-0" style="background-color: {{ $c->color_badge }};">
                        {{ $c->name }}
                    </span>
                </div>

                <!-- Nama Kegiatan Terkait -->
                <div class="text-[11px] text-indigo-700 font-semibold bg-indigo-50/70 px-2.5 py-1 rounded-lg flex items-center gap-1.5 truncate">
                    <i class="bi bi-calendar2-event"></i>
                    <span class="truncate">{{ $c->event ? $c->event->title : 'Kegiatan Umum' }}</span>
                </div>

                @if($c->description)
                    <p class="text-xs text-slate-500 line-clamp-2 bg-slate-50 p-2 rounded-xl border border-slate-100">{{ $c->description }}</p>
                @endif

                <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-xs">
                    <div class="flex items-center gap-2">
                        <span class="font-bold text-blue-700 bg-blue-50 px-2 py-0.5 rounded-md text-[11px]">{{ $c->total_guests }} Tamu</span>
                        <span class="text-emerald-600 font-bold text-[11px]"><i class="bi bi-check-circle-fill"></i> {{ $c->present_guests }}</span>
                        <span class="text-rose-600 font-bold text-[11px]"><i class="bi bi-x-circle-fill"></i> {{ $c->absent_guests }}</span>
                    </div>

                    <div class="flex items-center gap-1.5 shrink-0">
                        <a href="{{ route('classifications.edit', $c) }}" class="p-1.5 bg-indigo-50 text-indigo-700 rounded-lg transition" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <form action="{{ route('classifications.destroy', $c) }}" method="POST" onsubmit="return confirm('Hapus klasifikasi {{ $c->name }}?')" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1.5 bg-rose-50 text-rose-700 rounded-lg transition" title="Hapus">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-400 text-xs">
                Belum ada data klasifikasi untuk filter ini.
            </div>
        @endforelse
    </div>

    <!-- TAMPILAN DESKTOP: TABEL MASTER KLASIFIKASI -->
    <div class="hidden md:block bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-600 uppercase text-[11px] font-bold tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3.5">Nama Kegiatan</th>
                        <th class="px-6 py-3.5">Nama Klasifikasi</th>
                        <th class="px-6 py-3.5">Warna Badge</th>
                        <th class="px-6 py-3.5">Tamu Terdaftar</th>
                        <th class="px-6 py-3.5">Status Kehadiran</th>
                        <th class="px-6 py-3.5">Keterangan</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($classifications as $c)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-6 py-4 whitespace-nowrap text-xs font-bold text-indigo-900">
                                {{ $c->event ? $c->event->title : '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-3.5 h-3.5 rounded-full ring-2 ring-slate-200" style="background-color: {{ $c->color_badge }};"></span>
                                    <div class="font-black text-slate-800 text-sm">{{ $c->name }}</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-black text-white shadow-xs" style="background-color: {{ $c->color_badge }};">
                                    {{ $c->name }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-xs">
                                <span class="font-bold text-blue-600">{{ $c->total_guests }}</span> Tamu
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-xs">
                                <div class="flex items-center gap-2 font-medium">
                                    <span class="text-emerald-600"><i class="bi bi-check-circle-fill"></i> {{ $c->present_guests }} Hadir</span>
                                    <span class="text-slate-300">|</span>
                                    <span class="text-rose-600"><i class="bi bi-x-circle-fill"></i> {{ $c->absent_guests }} Tidak Hadir</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-500 max-w-xs truncate">
                                {{ $c->description ?? '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-xs">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('classifications.edit', $c) }}" class="p-2 text-slate-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit Klasifikasi">
                                        <i class="bi bi-pencil-square text-base"></i>
                                    </a>

                                    <form action="{{ route('classifications.destroy', $c) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus klasifikasi {{ $c->name }}? Pastikan tidak ada tamu yang terkait.')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-slate-600 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Hapus Klasifikasi">
                                            <i class="bi bi-trash3 text-base"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-slate-400">
                                <i class="bi bi-diagram-3 text-4xl mb-2 block"></i>
                                <p class="text-sm">Belum ada data klasifikasi.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
