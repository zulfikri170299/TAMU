@extends('layouts.app', ['headerTitle' => 'Edit Nama Kegiatan'])

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <a href="{{ route('guests.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-slate-900 transition">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Data Tamu</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <div class="pb-5 border-b border-slate-100 mb-6">
            <h3 class="text-lg font-bold text-slate-800">Edit Nama Kegiatan</h3>
            <p class="text-xs text-slate-500 mt-0.5">Perbarui nama acara, tanggal pelaksanaan, atau lokasi.</p>
        </div>

        <form action="{{ route('events.update', $event) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Nama Kegiatan (Acara) <span class="text-rose-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $event->title) }}" required
                       class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm font-semibold focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Tanggal Acara Pelaksanaan</label>
                    <input type="date" name="event_date" value="{{ old('event_date', $event->event_date?->format('Y-m-d')) }}"
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Tempat / Lokasi Kegiatan</label>
                    <input type="text" name="location" value="{{ old('location', $event->location) }}"
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Keterangan / Deskripsi Kegiatan</label>
                <textarea name="description" rows="3"
                          class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition">{{ old('description', $event->description) }}</textarea>
            </div>

            <div class="pt-2">
                <label class="flex items-center gap-2.5 cursor-pointer p-3 bg-blue-50/70 rounded-xl border border-blue-200">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $event->is_active) ? 'checked' : '' }} class="w-4 h-4 rounded text-blue-600 border-slate-300">
                    <div>
                        <span class="block text-xs font-bold text-blue-900">Jadikan Kegiatan Aktif Utama Saat Ini</span>
                        <span class="block text-[11px] text-blue-700/80">Menu presensi & penambahan tamu akan otomatis terarah ke kegiatan ini.</span>
                    </div>
                </label>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('guests.index') }}" class="px-4 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-sm transition">
                    Perbarui Kegiatan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
