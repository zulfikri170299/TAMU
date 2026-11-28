@extends('layouts.app', ['headerTitle' => 'Tambah Data Tamu'])

@section('content')
<div class="max-w-xl mx-auto space-y-3 sm:space-y-4">

    <div class="flex items-center justify-between">
        <a href="{{ route('guests.index', ['event_id' => $selectedEventId]) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-slate-900 transition">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Data Tamu</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-3.5 sm:p-6">
        <div class="pb-3 border-b border-slate-100 mb-3.5">
            <h3 class="text-sm sm:text-base font-bold text-slate-800">Form Tambah Tamu Undangan</h3>
            <p class="text-[11px] text-slate-500 mt-0.5">Isi data tamu undangan (Nama, Jabatan, Klasifikasi, Instansi, Kehadiran, Posisi Duduk, dan Keterangan).</p>
        </div>

        <form action="{{ route('guests.store') }}" method="POST" class="space-y-3"
              x-data="{
                  selectedClass: '{{ old('seating_classification_id', '') }}',
                  seatNumber: '{{ old('seat_number', '') }}',
                  seatOrder: '',
                  classNames: {
                      @foreach($classifications as $c)
                          '{{ $c->id }}': '{{ addslashes($c->name) }}',
                      @endforeach
                  },
                  updateSeatFromOrder() {
                      if (!this.seatOrder) return;
                      let cName = this.classNames[this.selectedClass] || '';
                      let cleanCode = cName.replace(/\s+/g, '');
                      this.seatNumber = cleanCode ? (cleanCode + ' (' + this.seatOrder + ')') : this.seatOrder;
                  }
              }">
            @csrf

            <!-- 1. PILIH NAMA KEGIATAN -->
            <div class="p-2.5 sm:p-3 bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-xl">
                <div class="flex items-center justify-between mb-1.5">
                    <label class="block text-[11px] font-black uppercase tracking-wider text-blue-900 flex items-center gap-1">
                        <i class="bi bi-calendar2-event-fill text-blue-600"></i>
                        <span>1. Nama Kegiatan <span class="text-rose-500">*</span></span>
                    </label>
                    <a href="{{ route('events.create') }}" class="text-[10px] font-bold text-blue-600 hover:underline">
                        + Baru
                    </a>
                </div>
                
                <select name="event_id" required
                        class="w-full px-2.5 py-1.5 sm:py-2 bg-white border border-blue-300 rounded-lg text-xs font-bold text-slate-800 focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
                    @foreach($events as $ev)
                        <option value="{{ $ev->id }}" {{ old('event_id', $selectedEventId) == $ev->id ? 'selected' : '' }}>
                            {{ $ev->title }} {{ $ev->is_active ? '★' : '' }} ({{ $ev->event_date ? $ev->event_date->format('d/m/Y') : '-' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- 2. DATA IDENTITAS TAMU SESUAI STRUKTUR TABEL RESMI -->
            <div class="space-y-2.5 pt-0.5">
                <h4 class="text-[10px] font-black uppercase tracking-wider text-slate-400">2. Identitas & Posisi Duduk Tamu</h4>

                <!-- NAMA -->
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">
                        Nama Lengkap Tamu <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus
                           class="w-full px-3 py-1.5 sm:py-2 bg-slate-50 border border-slate-300 rounded-lg text-xs sm:text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition font-semibold"
                           placeholder="Contoh: ZULFIKRI / Hendra Wijaya">
                </div>

                <!-- JABATAN & INSTANSI (GRID 2 KOLOM) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <!-- JABATAN -->
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">
                            Jabatan
                        </label>
                        <input type="text" name="position" value="{{ old('position') }}"
                               class="w-full px-3 py-1.5 sm:py-2 bg-slate-50 border border-slate-300 rounded-lg text-xs sm:text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition"
                               placeholder="Contoh: BA BAG BEKUM / Direktur">
                    </div>

                    <!-- INSTANSI -->
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">
                            Instansi
                        </label>
                        <input type="text" name="institution" value="{{ old('institution') }}"
                               class="w-full px-3 py-1.5 sm:py-2 bg-slate-50 border border-slate-300 rounded-lg text-xs sm:text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition"
                               placeholder="Contoh: POLDA NTB / Pemprov">
                    </div>
                </div>

                <!-- KLASIFIKASI & POSISI TEMPAT DUDUK -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <!-- KLASIFIKASI -->
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">
                            Klasifikasi
                        </label>
                        <select name="seating_classification_id" x-model="selectedClass" @change="updateSeatFromOrder()"
                                class="w-full px-3 py-1.5 sm:py-2 bg-slate-50 border border-slate-300 rounded-lg text-xs sm:text-sm font-semibold focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition">
                            <option value="">-- Pilih Klasifikasi --</option>
                            @foreach($classifications as $c)
                                <option value="{{ $c->id }}" {{ old('seating_classification_id') == $c->id ? 'selected' : '' }}>
                                    {{ $c->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- POSISI TEMPAT DUDUK DENGAN PEMILIH NOMOR URUT -->
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600">
                                Posisi Tempat Duduk
                            </label>
                            <span class="text-[10px] text-blue-600 font-bold">Pilih No Urut / Ketik</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <!-- Dropdown Pilih Nomor Urut Cepat -->
                            <select x-model="seatOrder" @change="updateSeatFromOrder()"
                                    class="w-24 px-2 py-1.5 sm:py-2 bg-blue-50 border border-blue-300 rounded-lg text-xs font-bold text-blue-800 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                <option value="">No Urut</option>
                                @for($i = 1; $i <= 50; $i++)
                                    <option value="{{ $i }}">No {{ $i }}</option>
                                @endfor
                            </select>

                            <!-- Input Teks Posisi Tempat Duduk (Contoh: TK4 (2)) -->
                            <input type="text" name="seat_number" x-model="seatNumber"
                                   class="flex-1 px-3 py-1.5 sm:py-2 bg-slate-50 border border-slate-300 rounded-lg text-xs sm:text-sm font-bold text-slate-800 focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition"
                                   placeholder="Contoh: TK4 (2)">
                        </div>
                    </div>
                </div>

                <!-- KEHADIRAN: KONFIRMASI KEHADIRAN & KEHADIRAN HARI H -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <!-- KONFIRMASI KEHADIRAN -->
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">
                            Konfirmasi Kehadiran
                        </label>
                        <select name="attendance_status"
                                class="w-full px-3 py-1.5 sm:py-2 bg-slate-50 border border-slate-300 rounded-lg text-xs sm:text-sm font-bold focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition">
                            <option value="tidak_hadir" {{ old('attendance_status', 'tidak_hadir') == 'tidak_hadir' ? 'selected' : '' }}>❌ TIDAK HADIR</option>
                            <option value="hadir" {{ old('attendance_status') == 'hadir' ? 'selected' : '' }}>✅ HADIR</option>
                        </select>
                    </div>

                    <!-- KEHADIRAN HARI H -->
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">
                            Kehadiran Hari H
                        </label>
                        <select name="attendance_day_h"
                                class="w-full px-3 py-1.5 sm:py-2 bg-slate-50 border border-slate-300 rounded-lg text-xs sm:text-sm font-bold focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition">
                            <option value="tidak_hadir" {{ old('attendance_day_h', 'tidak_hadir') == 'tidak_hadir' ? 'selected' : '' }}>❌ TIDAK HADIR</option>
                            <option value="hadir" {{ old('attendance_day_h') == 'hadir' ? 'selected' : '' }}>✅ HADIR</option>
                        </select>
                    </div>
                </div>

                <!-- KETERANGAN -->
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">
                        Keterangan / Catatan Khusus
                    </label>
                    <input type="text" name="notes" value="{{ old('notes') }}"
                           class="w-full px-3 py-1.5 sm:py-2 bg-slate-50 border border-slate-300 rounded-lg text-xs sm:text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition"
                           placeholder="Contoh: HADIR LANGSUNG / Undangan Pejabat Pemprov">
                </div>
            </div>

            <!-- BUTTONS -->
            <div class="pt-2.5 border-t border-slate-100 flex items-center justify-end gap-2">
                <a href="{{ route('guests.index', ['event_id' => $selectedEventId]) }}" class="px-3 py-1.5 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-lg transition">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-lg shadow-xs transition">
                    Simpan Data Tamu
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
