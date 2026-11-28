@extends('layouts.app', ['headerTitle' => 'Detail Tamu Undangan'])

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <a href="{{ route('guests.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-slate-900 transition">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Daftar Tamu</span>
        </a>

        <div class="flex items-center gap-2">
            <a href="{{ route('guests.badge', $guest) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-sm transition">
                <i class="bi bi-printer"></i>
                <span>Cetak ID Card / QR</span>
            </a>
            <a href="{{ route('guests.edit', $guest) }}" class="inline-flex items-center gap-1.5 px-3 py-2 bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs rounded-xl shadow-sm transition">
                <i class="bi bi-pencil"></i>
                <span>Edit Tamu</span>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- Left: Digital ID Pass Card -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 flex flex-col items-center text-center">
            <div class="w-full pb-4 mb-4 border-b border-slate-100 flex items-center justify-between">
                <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">KARTU TANDA MASUK</span>
                @if($guest->classification)
                    <span class="px-2 py-0.5 rounded text-[11px] font-black text-white" style="background-color: {{ $guest->classification->color_badge }};">
                        {{ $guest->classification->name }}
                    </span>
                @endif
            </div>

            <!-- QR Code Canvas -->
            <div id="qrcode" class="p-3 bg-white border-2 border-dashed border-slate-200 rounded-2xl shadow-inner mb-4"></div>

            <p class="font-mono font-bold text-sm text-blue-600 tracking-wider">{{ $guest->guest_code }}</p>
            <h4 class="font-black text-slate-800 text-base mt-1">{{ $guest->name }}</h4>
            <p class="text-xs text-slate-500">{{ $guest->institution ?? 'Tamu Undangan' }}</p>

            <div class="w-full mt-5 pt-4 border-t border-slate-100 text-left">
                <div class="bg-slate-50 p-2.5 rounded-xl border border-slate-100">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block">Klasifikasi:</span>
                    <span class="text-xs font-bold text-slate-700">{{ $guest->classification ? $guest->classification->name : '-' }}</span>
                </div>
            </div>

            <!-- Attendance status badge -->
            <div class="w-full mt-4">
                @php $badge = $guest->attendance_badge; @endphp
                <div class="py-2 px-3 rounded-xl border {{ $badge['bg'] }} text-xs font-bold flex items-center justify-center gap-2">
                    <span class="w-2 h-2 rounded-full {{ $badge['dot'] }}"></span>
                    <span>Status: {{ $badge['label'] }}</span>
                </div>
            </div>
        </div>

        <!-- Right: Information Details -->
        <div class="md:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-6">
            <div>
                <h3 class="text-base font-bold text-slate-800 pb-3 border-b border-slate-100">Informasi Lengkap Tamu</h3>
                <dl class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-4 text-xs">
                    <div>
                        <dt class="font-bold uppercase tracking-wider text-slate-400">Nama Lengkap</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-800">{{ $guest->name }}</dd>
                    </div>

                    <div>
                        <dt class="font-bold uppercase tracking-wider text-slate-400">Kode Tamu</dt>
                        <dd class="mt-1 text-sm font-mono font-bold text-blue-600">{{ $guest->guest_code }}</dd>
                    </div>

                    <div>
                        <dt class="font-bold uppercase tracking-wider text-slate-400">Instansi / Organisasi</dt>
                        <dd class="mt-1 text-sm text-slate-700">{{ $guest->institution ?? '-' }}</dd>
                    </div>

                    <div>
                        <dt class="font-bold uppercase tracking-wider text-slate-400">Kontak (HP / WhatsApp)</dt>
                        <dd class="mt-1 text-sm text-slate-700">{{ $guest->phone ?? '-' }}</dd>
                    </div>

                    <div>
                        <dt class="font-bold uppercase tracking-wider text-slate-400">Email</dt>
                        <dd class="mt-1 text-sm text-slate-700">{{ $guest->email ?? '-' }}</dd>
                    </div>

                    <div>
                        <dt class="font-bold uppercase tracking-wider text-slate-400">Klasifikasi</dt>
                        <dd class="mt-1 text-sm font-bold text-slate-800">
                            {{ $guest->classification ? $guest->classification->name . ' (' . $guest->classification->code . ')' : 'Belum Ditentukan' }}
                        </dd>
                    </div>

                    <div>
                        <dt class="font-bold uppercase tracking-wider text-slate-400">Posisi Tempat Duduk</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-800">
                            @if(filled($guest->seat_number))
                                <a href="{{ route('guests.seat', $guest) }}" class="text-blue-700 underline underline-offset-2">{{ $guest->seat_number }}</a>
                            @else
                                -
                            @endif
                        </dd>
                    </div>

                    <div>
                        <dt class="font-bold uppercase tracking-wider text-slate-400">Waktu Presensi Masuk</dt>
                        <dd class="mt-1 text-sm font-mono text-slate-700">
                            {{ $guest->check_in_time ? $guest->check_in_time->format('H:i:s, d M Y') : 'Belum Melakukan Presensi' }}
                        </dd>
                    </div>

                    <div>
                        <dt class="font-bold uppercase tracking-wider text-slate-400">Dicatat Kehadiran Oleh</dt>
                        <dd class="mt-1 text-sm text-slate-700">
                            {{ $guest->checkedInByUser ? $guest->checkedInByUser->name . ' (' . $guest->checkedInByUser->role_label . ')' : '-' }}
                        </dd>
                    </div>

                    <div>
                        <dt class="font-bold uppercase tracking-wider text-slate-400">Waktu Pendaftaran</dt>
                        <dd class="mt-1 text-sm text-slate-700">{{ $guest->created_at->format('d/m/Y H:i') }}</dd>
                    </div>
                </dl>
            </div>

            @if($guest->notes)
                <div class="pt-4 border-t border-slate-100">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Catatan Tambahan</h4>
                    <p class="text-xs text-slate-700 bg-amber-50 p-3 rounded-xl border border-amber-200/80 leading-relaxed">{{ $guest->notes }}</p>
                </div>
            @endif

            <!-- Quick Presence Toggle -->
            <div class="pt-4 border-t border-slate-100">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">Ubah Status Kehadiran Secara Langsung:</h4>
                <div class="flex flex-wrap gap-2.5">
                    <form action="{{ route('guests.mark', $guest) }}" method="POST">
                        @csrf
                        <input type="hidden" name="status" value="hadir">
                        <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center gap-1.5 {{ $guest->attendance_status == 'hadir' ? 'ring-2 ring-emerald-400 ring-offset-2' : '' }}">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Tandai Hadir</span>
                        </button>
                    </form>

                    <form action="{{ route('guests.mark', $guest) }}" method="POST">
                        @csrf
                        <input type="hidden" name="status" value="tidak_hadir">
                        <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center gap-1.5 {{ $guest->attendance_status == 'tidak_hadir' ? 'ring-2 ring-rose-400 ring-offset-2' : '' }}">
                            <i class="bi bi-x-circle-fill"></i>
                            <span>Tandai Tidak Hadir</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
