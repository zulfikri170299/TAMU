<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Sistem Pendataan Tamu' }} - TamuApp</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        @media print {
            .no-print { display: none !important; }
            .print-only { display: block !important; }
        }
        /* Mencegah overflow horizontal pada mobile di seluruh halaman */
        body {
            overflow-x: hidden;
            width: 100%;
        }
    </style>
</head>
<body class="min-h-full bg-slate-50 text-slate-800 antialiased overflow-x-hidden" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex flex-col lg:flex-row">

        <!-- Mobile Sidebar Backdrop -->
        <div x-show="sidebarOpen" 
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-slate-900/70 backdrop-blur-xs z-40 lg:hidden" 
             @click="sidebarOpen = false" x-cloak></div>

        <!-- Sidebar Navigation (Drawer di Mobile, Sticky di Desktop) -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               class="fixed inset-y-0 left-0 z-50 w-72 sm:w-64 bg-slate-900 text-white flex flex-col transition-transform duration-300 ease-in-out lg:sticky lg:top-0 lg:h-screen lg:shrink-0 no-print shadow-2xl lg:shadow-none">
            
            <!-- Logo Header -->
            <div class="h-16 flex items-center justify-between px-5 bg-slate-950/40 border-b border-slate-800 shrink-0">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-blue-600 to-indigo-500 flex items-center justify-center text-white shadow-lg shadow-blue-500/30 shrink-0">
                        <i class="bi bi-person-badge-fill text-xl"></i>
                    </div>
                    <div class="min-w-0">
                        <h1 class="font-bold text-base tracking-tight leading-tight truncate">Presensi Tamu</h1>
                        <p class="text-xs text-slate-400 font-medium">Klasifikasi</p>
                    </div>
                </div>
                <button @click="sidebarOpen = false" class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition" aria-label="Tutup Menu">
                    <i class="bi bi-x-lg text-lg"></i>
                </button>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                @if(auth()->user()->hasRole(['superadmin', 'koordinator']))
                <div class="px-3 pb-1 text-[11px] font-bold tracking-wider uppercase text-slate-400">Menu Utama</div>
                @endif

                <!-- Dashboard (hanya untuk Superadmin & Koordinator) -->
                @if(auth()->user()->hasRole(['superadmin', 'koordinator']))
                <a href="{{ route('dashboard') }}" 
                   @click="sidebarOpen = false"
                   class="flex items-center px-3.5 py-2.5 text-sm font-semibold rounded-xl transition-colors {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="bi bi-grid-1x2-fill mr-3 text-base {{ request()->routeIs('dashboard') ? 'text-white' : 'text-slate-400' }}"></i>
                    <span>Dashboard</span>
                </a>
                @endif

                <div class="px-3 pt-4 pb-1 text-[11px] font-bold tracking-wider uppercase text-slate-400">Data & Tamu</div>

                <!-- Data Tamu -->
                <a href="{{ route('guests.index') }}" 
                   @click="sidebarOpen = false"
                   class="flex items-center px-3.5 py-2.5 text-sm font-semibold rounded-xl transition-colors {{ request()->routeIs('guests.*') && !request()->routeIs('guests.report') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="bi bi-people mr-3 text-base {{ request()->routeIs('guests.*') && !request()->routeIs('guests.report') ? 'text-white' : 'text-slate-400' }}"></i>
                    <span>Data Tamu</span>
                </a>

                <!-- Rekap Laporan (Semua Role termasuk Anggota) -->
                <a href="{{ route('guests.report') }}" 
                   @click="sidebarOpen = false"
                   class="flex items-center px-3.5 py-2.5 text-sm font-semibold rounded-xl transition-colors {{ request()->routeIs('guests.report') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="bi bi-printer mr-3 text-base {{ request()->routeIs('guests.report') ? 'text-white' : 'text-slate-400' }}"></i>
                    <span>Cetak Laporan</span>
                </a>

                @if(auth()->user()->isSuperAdmin())
                    <div class="px-3 pt-4 pb-1 text-[11px] font-bold tracking-wider uppercase text-slate-400">Pengaturan Super Admin</div>

                    <!-- Klasifikasi (VIP, TK1, TK2, etc) -->
                    <a href="{{ route('classifications.index') }}" 
                       @click="sidebarOpen = false"
                       class="flex items-center px-3.5 py-2.5 text-sm font-semibold rounded-xl transition-colors {{ request()->routeIs('classifications.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <i class="bi bi-diagram-3-fill mr-3 text-base {{ request()->routeIs('classifications.*') ? 'text-white' : 'text-amber-400' }}"></i>
                        <span>Klasifikasi</span>
                        <span class="ml-auto bg-amber-500/20 text-amber-300 text-[10px] font-bold px-1.5 py-0.5 rounded">VIP-TK4</span>
                    </a>

                    <!-- Kelola Pengguna -->
                    <a href="{{ route('users.index') }}" 
                       @click="sidebarOpen = false"
                       class="flex items-center px-3.5 py-2.5 text-sm font-semibold rounded-xl transition-colors {{ request()->routeIs('users.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <i class="bi bi-person-gear mr-3 text-base {{ request()->routeIs('users.*') ? 'text-white' : 'text-slate-400' }}"></i>
                        <span>Pengguna & Role</span>
                    </a>
                @endif
            </nav>

            <!-- Bottom Actions -->
            <div class="p-3 border-t border-slate-800 shrink-0">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2.5 text-sm text-rose-400 hover:text-rose-300 hover:bg-rose-500/10 rounded-xl transition-colors font-semibold">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Keluar (Logout)</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0 max-w-full overflow-x-hidden">
            
            <!-- Top Navbar -->
            <header class="h-16 bg-white border-b border-slate-200 sticky top-0 z-30 flex items-center justify-between px-3.5 sm:px-6 no-print shrink-0">
                <div class="flex items-center space-x-2 sm:space-x-3 min-w-0">
                    <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-xl text-slate-600 hover:bg-slate-100 transition focus:outline-none shrink-0" aria-label="Buka Menu">
                        <i class="bi bi-list text-2xl leading-none"></i>
                    </button>
                    <div class="min-w-0">
                        <h2 class="text-sm sm:text-lg font-bold text-slate-800 tracking-tight truncate">{{ $headerTitle ?? 'Dashboard' }}</h2>
                    </div>
                </div>

                <div class="flex items-center space-x-2 sm:space-x-3 shrink-0">
                    <!-- Quick Data Tamu Button (Desktop) -->
                    <a href="{{ route('guests.index') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-semibold shadow-sm transition">
                        <i class="bi bi-people-fill"></i>
                        <span>Data Tamu</span>
                    </a>

                    <div class="h-6 w-px bg-slate-200 hidden sm:block"></div>

                    <!-- User status chip with Dropdown Menu -->
                    <div class="relative" x-data="{ userDropdown: false }">
                        <button @click="userDropdown = !userDropdown" type="button" class="flex items-center space-x-2 p-1 rounded-xl hover:bg-slate-100 transition focus:outline-none">
                            <div class="text-right hidden sm:block">
                                <p class="text-xs font-bold text-slate-800">{{ auth()->user()->name }}</p>
                                <p class="text-[11px] text-slate-500">{{ auth()->user()->role_label }}</p>
                            </div>
                            <div class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 border border-blue-200 flex items-center justify-center font-bold text-xs shrink-0">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <i class="bi bi-chevron-down text-xs text-slate-400 hidden sm:block"></i>
                        </button>

                        <!-- Dropdown Menu -->
                        <div x-show="userDropdown" 
                             @click.away="userDropdown = false"
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-52 bg-white rounded-2xl shadow-xl border border-slate-200 py-2 z-50 text-xs" x-cloak>
                            
                            <div class="px-4 py-2 border-b border-slate-100">
                                <p class="font-bold text-slate-800 truncate">{{ auth()->user()->name }}</p>
                                <span class="inline-block mt-0.5 px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-700">
                                    {{ auth()->user()->role_label }}
                                </span>
                            </div>

                            <a href="{{ route('profile') }}" class="flex items-center gap-2 px-4 py-2.5 text-slate-700 hover:bg-slate-50 transition font-semibold">
                                <i class="bi bi-person-circle text-base text-slate-400"></i>
                                <span>Profil Saya</span>
                            </a>

                            <div class="border-t border-slate-100 my-1"></div>

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-rose-600 hover:bg-rose-50 transition font-semibold">
                                    <i class="bi bi-box-arrow-right text-base text-rose-500"></i>
                                    <span>Keluar (Logout)</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="flex-1 p-2.5 sm:p-6 lg:p-8 max-w-full overflow-x-hidden">
                @if (session('success'))
                    <div class="mb-4 sm:mb-5 flex items-center p-3.5 sm:p-4 text-emerald-800 rounded-xl bg-emerald-50 border border-emerald-200 shadow-sm" role="alert">
                        <i class="bi bi-check-circle-fill text-lg sm:text-xl mr-3 text-emerald-500 shrink-0"></i>
                        <div class="text-xs sm:text-sm font-medium">{{ session('success') }}</div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 sm:mb-5 flex items-center p-3.5 sm:p-4 text-rose-800 rounded-xl bg-rose-50 border border-rose-200 shadow-sm" role="alert">
                        <i class="bi bi-exclamation-triangle-fill text-lg sm:text-xl mr-3 text-rose-500 shrink-0"></i>
                        <div class="text-xs sm:text-sm font-medium">{{ session('error') }}</div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 sm:mb-5 p-3.5 sm:p-4 text-rose-800 rounded-xl bg-rose-50 border border-rose-200 shadow-sm">
                        <div class="flex items-center mb-1">
                            <i class="bi bi-x-circle-fill text-base sm:text-lg mr-2 text-rose-500 shrink-0"></i>
                            <span class="text-xs sm:text-sm font-bold">Harap periksa kesalahan input berikut:</span>
                        </div>
                        <ul class="list-disc list-inside text-xs space-y-1 ml-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot ?? '' }}
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
