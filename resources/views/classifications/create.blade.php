@extends('layouts.app', ['headerTitle' => 'Tambah Klasifikasi'])

@section('content')
<div class="max-w-2xl mx-auto space-y-5">

    <div class="flex items-center justify-between">
        <a href="{{ route('classifications.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-slate-900 transition">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Daftar Klasifikasi</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-7">
        <div class="pb-4 border-b border-slate-100 mb-5">
            <h3 class="text-base sm:text-lg font-black text-slate-800">Form Tambah Klasifikasi</h3>
            <p class="text-xs text-slate-500 mt-0.5">Pilih kegiatan terlebih dahulu, lalu tambahkan klasifikasi (VIP, TK 1, dll.).</p>
        </div>

        <form action="{{ route('classifications.store') }}" method="POST" class="space-y-4">
            @csrf

            <!-- 1. PILIH NAMA KEGIATAN -->
            <div class="p-3.5 bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-2xl">
                <label class="block text-xs font-black uppercase tracking-wider text-blue-900 mb-1.5 flex items-center gap-1.5">
                    <i class="bi bi-calendar2-event-fill text-blue-600 text-sm"></i>
                    <span>1. Nama Kegiatan <span class="text-rose-500">*</span></span>
                </label>
                <select name="event_id" required
                        class="w-full px-3 py-2.5 bg-white border border-blue-300 rounded-xl text-xs sm:text-sm font-bold text-slate-800 focus:ring-2 focus:ring-blue-500 focus:outline-none transition shadow-xs">
                    @foreach($events as $ev)
                        <option value="{{ $ev->id }}" {{ old('event_id', $selectedEventId) == $ev->id ? 'selected' : '' }}>
                            {{ $ev->title }} {{ $ev->is_active ? '★ (Sedang Aktif)' : '' }} - {{ $ev->event_date ? $ev->event_date->format('d/m/Y') : '' }}
                        </option>
                    @endforeach
                </select>
                <p class="text-[11px] text-blue-700/80 mt-1 flex items-center gap-1">
                    <i class="bi bi-info-circle"></i>
                    <span>Klasifikasi ini akan terhubung khusus untuk kegiatan di atas.</span>
                </p>
            </div>

            <!-- 2. DETAIL KLASIFIKASI -->
            <div class="space-y-3.5 pt-1">
                <h4 class="text-xs font-black uppercase tracking-wider text-slate-400">2. Detail Klasifikasi</h4>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 items-end">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">
                            Nama Klasifikasi <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="name" value="{{ old('name') }}" required autofocus
                               class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs sm:text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition font-semibold"
                               placeholder="Contoh: VIP atau TK 1">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">
                            Warna Badge
                        </label>
                        <div class="flex items-center gap-2">
                            <input type="color" name="color_badge" value="{{ old('color_badge', '#2563eb') }}"
                                   class="w-10 h-9 p-1 bg-white border border-slate-300 rounded-xl cursor-pointer">
                            <span class="text-[11px] text-slate-500 font-semibold">Pilih warna</span>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">
                        Keterangan / Catatan
                    </label>
                    <textarea name="description" rows="2"
                              class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs sm:text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition"
                              placeholder="Tuliskan keterangan jika ada...">{{ old('description') }}</textarea>
                </div>
            </div>

            <!-- BUTTONS -->
            <div class="pt-3 border-t border-slate-100 flex flex-col-reverse sm:flex-row items-center justify-end gap-2">
                <a href="{{ route('classifications.index') }}" class="w-full sm:w-auto px-4 py-2 text-center text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition">
                    Batal
                </a>
                <button type="submit" class="w-full sm:w-auto px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-sm transition">
                    Simpan Klasifikasi
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
