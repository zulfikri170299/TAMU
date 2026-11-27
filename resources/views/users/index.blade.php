@extends('layouts.app', ['headerTitle' => 'Kelola Pengguna & Role'])

@section('content')
<div class="space-y-4 sm:space-y-6">

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3.5 bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h3 class="text-base sm:text-lg font-bold text-slate-800 flex items-center gap-2">
                <i class="bi bi-person-gear text-indigo-600"></i>
                <span>Manajemen Pengguna (3 Role)</span>
            </h3>
            <p class="text-xs text-slate-500 mt-0.5">
                Kelola akun petugas: <strong>Super Admin</strong>, <strong>Koordinator Tamu</strong>, dan <strong>Anggota</strong>.
            </p>
        </div>

        <a href="{{ route('users.create') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-sm transition shrink-0">
            <i class="bi bi-person-plus-fill"></i>
            <span>+ Tambah Pengguna Baru</span>
        </a>
    </div>

    <!-- TAMPILAN MOBILE: KARTU PENGGUNA RESPONSIF -->
    <div class="block md:hidden space-y-3">
        @forelse($users as $user)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-4 space-y-3">
                <div class="flex items-start justify-between gap-2.5">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-9 h-9 rounded-full bg-blue-50 text-blue-600 border border-blue-200 flex items-center justify-center font-black text-xs shrink-0">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <h4 class="font-bold text-slate-800 text-sm truncate">{{ $user->name }}</h4>
                            <p class="text-[11px] text-slate-400 font-mono truncate">@ {{ $user->username ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="shrink-0">
                        @if($user->isSuperAdmin())
                            <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-black bg-amber-100 text-amber-800 border border-amber-300">
                                Super Admin
                            </span>
                        @elseif($user->isKoordinator())
                            <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-black bg-indigo-100 text-indigo-800 border border-indigo-300">
                                Koordinator
                            </span>
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-black bg-emerald-100 text-emerald-800 border border-emerald-300">
                                Anggota
                            </span>
                        @endif
                    </div>
                </div>

                <div class="text-xs text-slate-600 space-y-1 bg-slate-50 p-2.5 rounded-xl border border-slate-100">
                    <p class="truncate"><i class="bi bi-envelope text-slate-400 mr-1.5"></i>{{ $user->email }}</p>
                    @if($user->phone)
                        <p class="truncate"><i class="bi bi-telephone text-slate-400 mr-1.5"></i>{{ $user->phone }}</p>
                    @endif
                </div>

                <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-xs">
                    <div>
                        @if($user->is_active)
                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-600">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-rose-600">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                Nonaktif
                            </span>
                        @endif
                    </div>

                    <div class="flex items-center gap-1.5 shrink-0">
                        <a href="{{ route('users.edit', $user) }}" class="p-1.5 bg-indigo-50 text-indigo-700 rounded-lg transition" title="Edit Akun">
                            <i class="bi bi-pencil-square"></i>
                        </a>

                        @if(auth()->id() !== $user->id)
                            <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus akun {{ $user->name }}?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 bg-rose-50 text-rose-700 rounded-lg transition" title="Hapus Akun">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-400 text-xs">
                Belum ada data pengguna.
            </div>
        @endforelse
    </div>

    <!-- TAMPILAN DESKTOP: TABEL MASTER PENGGUNA -->
    <div class="hidden md:block bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-600 uppercase text-[11px] font-bold tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3.5">Nama & Username</th>
                        <th class="px-6 py-3.5">Email & Kontak</th>
                        <th class="px-6 py-3.5">Hak Akses (Role)</th>
                        <th class="px-6 py-3.5">Status Akun</th>
                        <th class="px-6 py-3.5">Terdaftar</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $user)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-6 py-3.5 whitespace-nowrap">
                                <div class="font-bold text-slate-800">{{ $user->name }}</div>
                                <div class="text-xs font-mono text-slate-500">Username: {{ $user->username ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-3.5 whitespace-nowrap text-xs text-slate-600">
                                <div>{{ $user->email }}</div>
                                <div class="text-slate-400 mt-0.5">{{ $user->phone ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-3.5 whitespace-nowrap">
                                @if($user->isSuperAdmin())
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-black bg-amber-100 text-amber-800 border border-amber-300">
                                        <i class="bi bi-shield-check mr-1.5 text-amber-600"></i> Super Admin
                                    </span>
                                @elseif($user->isKoordinator())
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-black bg-indigo-100 text-indigo-800 border border-indigo-300">
                                        <i class="bi bi-people-fill mr-1.5 text-indigo-600"></i> Koordinator Tamu
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-black bg-emerald-100 text-emerald-800 border border-emerald-300">
                                        <i class="bi bi-person-check-fill mr-1.5 text-emerald-600"></i> Anggota
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-3.5 whitespace-nowrap">
                                @if($user->is_active)
                                    <span class="inline-flex items-center gap-1 text-xs font-bold text-emerald-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 text-xs font-bold text-rose-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-3.5 whitespace-nowrap text-xs text-slate-500">
                                {{ $user->created_at->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-3.5 whitespace-nowrap text-right text-xs">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('users.edit', $user) }}" class="p-1.5 text-slate-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit Akun">
                                        <i class="bi bi-pencil-square text-base"></i>
                                    </a>

                                    @if(auth()->id() !== $user->id)
                                        <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun {{ $user->name }}?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-slate-600 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Hapus Akun">
                                                <i class="bi bi-trash3 text-base"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-400 text-xs">
                                Belum ada data pengguna.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
