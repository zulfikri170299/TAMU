<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-950">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Sistem Pendataan Tamu Polda NTB</title>
    <link rel="icon" type="image/png" href="{{ asset('images/lambang-polda-ntb.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen flex flex-col justify-center items-center py-8 px-4 sm:px-6 bg-slate-950 font-sans text-slate-100 selection:bg-blue-600 selection:text-white relative overflow-y-auto">

    <!-- Background Foto Gedung Mapolda NTB -->
    <div class="fixed inset-0 z-0 bg-cover bg-center bg-no-repeat filter blur-[1.5px] scale-105"
         style="background-image: url('{{ asset('images/gedung-polda-ntb.jpg') }}');">
    </div>

    <!-- Overlay Gradasi Gelap Elegan untuk Kontras & Keterbacaan Maksimal -->
    <div class="fixed inset-0 z-0 bg-gradient-to-b from-slate-950/90 via-slate-950/80 to-slate-950/95"></div>

    <!-- Kontainer Form Login (Vertikal Rapi & Terpusat) -->
    <div class="relative z-10 w-full max-w-md my-auto" x-data="{ selectedRole: 'superadmin', showPassword: false }">
        
        <!-- Header & Logo Polda NTB (Disusun Vertikal Sempurna) -->
        <div class="flex flex-col items-center justify-center text-center mb-6">
            <!-- Lambang Polda NTB -->
            <div class="mb-3">
                <img src="{{ asset('images/lambang-polda-ntb.png') }}" 
                     alt="Lambang Polda NTB" 
                     class="w-20 h-auto sm:w-24 max-h-24 sm:max-h-28 object-contain mx-auto filter drop-shadow-[0_8px_16px_rgba(0,0,0,0.8)]">
            </div>

            <!-- Badge Instansi (Selalu di bawah logo dan berada di tengah) -->
            <div class="mb-2">
                <span class="inline-flex items-center px-3.5 py-1 rounded-full bg-slate-900/90 border border-amber-500/30 text-amber-400 text-[11px] font-bold tracking-widest uppercase shadow-sm">
                    Kepolisian Daerah Nusa Tenggara Barat
                </span>
            </div>

            <!-- Judul Aplikasi -->
            <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white drop-shadow-md">
                Sistem Pendataan Tamu
            </h1>
            <p class="text-xs sm:text-sm text-slate-300 font-medium mt-1">
                Data Aman, Tepat dan Akurat
            </p>
        </div>

        <!-- Login Card Glassmorphism -->
        <div class="bg-slate-900/85 backdrop-blur-xl border border-white/10 rounded-3xl p-6 sm:p-8 shadow-[0_25px_60px_-15px_rgba(0,0,0,0.9)]">
            
            {{-- Alert Notifikasi Error --}}
            @if (session('error'))
                <div class="mb-5 p-3 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-300 text-xs flex items-center gap-2.5">
                    <i class="bi bi-exclamation-triangle-fill text-base text-rose-400 shrink-0"></i>
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
            @endif

            {{-- Alert Notifikasi Berhasil --}}
            @if (session('success'))
                <div class="mb-5 p-3 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-xs flex items-center gap-2.5">
                    <i class="bi bi-check-circle-fill text-base text-emerald-400 shrink-0"></i>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4" id="loginForm">
                @csrf
                
                <!-- Input Email / Username -->
                <div>
                    <label for="login" class="block text-xs font-bold text-slate-200 mb-1.5 uppercase tracking-wider">
                        Email atau Username
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="bi bi-person-badge text-base"></i>
                        </div>
                        <input type="text" name="login" id="login" required autofocus
                               value="{{ old('login', 'admin@tamu.com') }}"
                               class="w-full pl-10 pr-4 py-2.5 bg-slate-950/80 border border-slate-700/80 rounded-xl text-white placeholder-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-inner"
                               placeholder="admin@tamu.com atau superadmin">
                    </div>
                    @error('login')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Input Password -->
                <div>
                    <label for="password" class="block text-xs font-bold text-slate-200 mb-1.5 uppercase tracking-wider">
                        Kata Sandi (Password)
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="bi bi-shield-lock text-base"></i>
                        </div>
                        <input :type="showPassword ? 'text' : 'password'" name="password" id="password" required
                               value="password"
                               class="w-full pl-10 pr-11 py-2.5 bg-slate-950/80 border border-slate-700/80 rounded-xl text-white placeholder-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-inner"
                               placeholder="••••••••">
                        <button type="button"
                                @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-blue-400 transition"
                                :title="showPassword ? 'Sembunyikan password' : 'Lihat password'">
                            <i :class="showPassword ? 'bi bi-eye-slash-fill' : 'bi bi-eye-fill'" class="text-base"></i>
                        </button>
                    </div>
                </div>

                <!-- Remember Me & Default Password Hint -->
                <div class="flex items-center justify-between text-xs text-slate-400 pt-1">
                    <label class="flex items-center cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded bg-slate-950 border-slate-700 text-blue-600 focus:ring-0">
                        <span class="ml-2 text-slate-300">Ingat saya</span>
                    </label>
                    <span class="text-slate-400 text-[11px]">Default: <code class="bg-slate-800 px-1 py-0.5 rounded text-amber-300 font-mono">password</code></span>
                </div>

                <!-- Tombol Submit -->
                <button type="submit" class="w-full py-3 px-4 bg-gradient-to-r from-blue-600 via-indigo-600 to-blue-700 hover:from-blue-500 hover:to-indigo-500 text-white font-bold rounded-xl shadow-lg shadow-blue-600/30 text-sm transition duration-200 flex items-center justify-center space-x-2">
                    <i class="bi bi-box-arrow-in-right text-lg"></i>
                    <span>Masuk ke Sistem</span>
                </button>
            </form>

            <!-- 1-Click Fast Role Selector for Testing -->
            <div class="mt-6 pt-5 border-t border-white/10">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2.5 text-center">Akun Cepat (Uji Coba 3 Role):</p>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" 
                            onclick="fillAccount('admin@tamu.com', 'password')"
                            class="px-2 py-2 rounded-xl bg-amber-500/10 hover:bg-amber-500/20 border border-amber-500/30 text-amber-300 text-xs text-center transition">
                        <div class="font-bold">Super Admin</div>
                        <div class="text-[10px] text-amber-400/70">Full Akses</div>
                    </button>
                    <button type="button" 
                            onclick="fillAccount('koordinator@tamu.com', 'password')"
                            class="px-2 py-2 rounded-xl bg-indigo-500/10 hover:bg-indigo-500/20 border border-indigo-500/30 text-indigo-300 text-xs text-center transition">
                        <div class="font-bold">Koordinator</div>
                        <div class="text-[10px] text-indigo-400/70">Data Tamu</div>
                    </button>
                    <button type="button" 
                            onclick="fillAccount('anggota@tamu.com', 'password')"
                            class="px-2 py-2 rounded-xl bg-emerald-500/10 hover:bg-emerald-500/20 border border-emerald-500/30 text-emerald-300 text-xs text-center transition">
                        <div class="font-bold">Anggota</div>
                        <div class="text-[10px] text-emerald-400/70">Presensi/Scan</div>
                    </button>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-6 text-xs text-slate-400">
            &copy; 2026 Kepolisian Daerah Nusa Tenggara Barat &bull; Polda NTB
        </div>
    </div>

    <script>
        function fillAccount(login, password) {
            document.getElementById('login').value = login;
            document.getElementById('password').value = password;
        }
    </script>
</body>
</html>