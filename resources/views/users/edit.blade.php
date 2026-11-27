@extends('layouts.app', ['headerTitle' => 'Edit Pengguna'])

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <a href="{{ route('users.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-slate-900 transition">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Daftar Pengguna</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <div class="pb-5 border-b border-slate-100 mb-6">
            <h3 class="text-lg font-bold text-slate-800">Edit Data Pengguna: {{ $user->name }}</h3>
            <p class="text-xs text-slate-500 mt-0.5">Perbarui informasi akun, role, atau kata sandi.</p>
        </div>

        <form action="{{ route('users.update', $user) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Username <span class="text-rose-500">*</span></label>
                    <input type="text" name="username" value="{{ old('username', $user->username) }}" required
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Alamat Email <span class="text-rose-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Nomor Telepon / WA</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Hak Akses / Peran (Role) <span class="text-rose-500">*</span></label>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <label class="p-3 border rounded-xl flex items-start gap-2.5 cursor-pointer hover:bg-slate-50 transition border-slate-300">
                        <input type="radio" name="role" value="superadmin" {{ old('role', $user->role) == 'superadmin' ? 'checked' : '' }} class="mt-0.5 text-blue-600">
                        <div>
                            <span class="block text-xs font-bold text-slate-800">Super Admin</span>
                            <span class="text-[11px] text-slate-500">Kelola semua fitur & klasifikasi</span>
                        </div>
                    </label>

                    <label class="p-3 border rounded-xl flex items-start gap-2.5 cursor-pointer hover:bg-slate-50 transition border-slate-300">
                        <input type="radio" name="role" value="koordinator" {{ old('role', $user->role) == 'koordinator' ? 'checked' : '' }} class="mt-0.5 text-blue-600">
                        <div>
                            <span class="block text-xs font-bold text-slate-800">Koordinator</span>
                            <span class="text-[11px] text-slate-500">Kelola tamu & rekap laporan</span>
                        </div>
                    </label>

                    <label class="p-3 border rounded-xl flex items-start gap-2.5 cursor-pointer hover:bg-slate-50 transition border-slate-300">
                        <input type="radio" name="role" value="anggota" {{ old('role', $user->role) == 'anggota' ? 'checked' : '' }} class="mt-0.5 text-blue-600">
                        <div>
                            <span class="block text-xs font-bold text-slate-800">Anggota</span>
                            <span class="text-[11px] text-slate-500">Mencatat presensi tamu</span>
                        </div>
                    </label>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Ganti Kata Sandi (Opsional)</h4>
                <p class="text-[11px] text-slate-500 mb-3">Kosongkan jika kata sandi tidak ingin diubah.</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Kata Sandi Baru</label>
                        <input type="password" name="password"
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" name="password_confirmation"
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition">
                    </div>
                </div>
            </div>

            <div class="pt-2">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }} class="w-4 h-4 rounded text-blue-600 border-slate-300">
                    <span class="text-xs font-bold text-slate-700">Akun Aktif</span>
                </label>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('users.index') }}" class="px-4 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-sm transition">
                    Perbarui Pengguna
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
