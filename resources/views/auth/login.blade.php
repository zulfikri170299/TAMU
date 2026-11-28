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
<body class="min-h-full relative flex items-center justify-center p-4 sm:p-6 bg-slate-950 font-sans text-slate-100 selection:bg-blue-600 selection:text-white">

    <!-- Background Foto Gedung Mapolda NTB -->
    <div class="fixed inset-0 z-0 bg-cover bg-center bg-no-repeat filter blur-[1px] transform scale-105"
         style="background-image: url('{{ asset('images/gedung-polda-ntb.jpg') }}');">
    </div>

    <!-- Overlay Gradasi Gelap Elegan untuk Kontras Maksimal -->
    <div class="fixed inset-0 z-0 bg-gradient-to-t from-slate-950 via-slate-950/85 to-slate-900/80 backdrop-brightness-75"></div>

    <div class="relative z-10 w-full max-w-md my-auto py-4" x-data="{ selectedRole: 'superadmin', showPassword: false }">
        <!-- Logo & Header Polda NTB -->
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center p-2.5 rounded-2xl bg-slate-900/80 backdrop-blur-md border border-white/15 shadow-2xl mb-3">
                <img src="{{ asset('images/lambang-polda-ntb.png') }}" 
                     alt="Lambang Polda NTB" 
                     class="w-20 h-24 sm:w-24 sm:h-28 object-contain drop-shadow-[0_10px_20px_rgba(0,0,0,0.6)]">
            </div>
            <div class="inline-block px-3 py-1 rounded-full bg-blue-500/10 border border-blue-400/20 text-amber-400 text-[11px] font-bold tracking-widest uppercase mb-1">
                Kepolisian Daerah Nusa Tenggara Barat
            </div>
            <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white mt-1">Sistem Pendataan Tamu</h1>
            <p class="text-xs sm:text-sm text-slate-300 font-medium mt-1">Data Aman, Tepat dan Akurat</p>
        </div>

        <!-- Login Card Glassmorphism -->
        <div class="bg-slate-900/85 backdrop-blur-xl border border-white/15 rounded-3xl p-6 sm:p-8 shadow-[0_25px_60px_-15px_rgba(0,0,0,0.85)]">
            @if (session('error'))
                <div class="mb-5 p-3 rounded-xl bg-rose-500/20 border border-rose-500/30 text-rose-300 text-xs flex items-center">
                    <i class="bi bi-exclamation-triangle-fill text-base mr-2 shrink-0"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if (session('success'))
                <div class="mb-5 p-3 rounded-xl bg-emerald-500/20 border border-emerald-500/30 text-emerald-300 text-xs flex items-center">
                    <i class="bi bi-check-circle-fill text-base mr-2 shrink-0"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4" id="loginForm">
                @csrf
                <div>
                    <label for="login" class="block text-xs font-bold text-slate-200 mb-1.5 uppercase tracking-wider">Email atau Username</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="bi bi-person-badge"></i>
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

                <div>
                    <label for="password" class="block text-xs font-bold text-slate-200 mb-1.5 uppercase tracking-wider">Kata Sandi (Password)</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                        <input :type="showPassword ? 'text' : 'password'" name="password" id="password" required
                               value="password"
                               class="w-full pl-10 pr-11 py-2.5 bg-slate-950/80 border border-slate-700/80 rounded-xl text-white placeholder-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-inner"
                               placeholder="••••••••">
                        <button type="button"
                                @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-blue-400 transition"
                                :title="showPassword ? 'Sembunyikan password' : 'Lihat password'">
                            <i :class="showPassword ? 'bi bi-eye-slash-fill' : 'bi bi-eye-fill'"></i>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs text-slate-400 pt-1">
                    <label class="flex items-center cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded bg-slate-950 border-slate-700 text-blue-600 focus:ring-0">
                        <span class="ml-2 text-slate-300">Ingat saya</span>
                    </label>
                    <span class="text-slate-400 text-[11px]">Default: <code class="bg-slate-800 px-1 py-0.5 rounded text-amber-300">password</code></span>
                </div>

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