<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0F1B2D">
    <meta name="description" content="TransLoka — Sistem Informasi Pengelolaan Transportasi Lokal untuk trayek, armada, jadwal keberangkatan, dan tiket QR.">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>@yield('title', 'TransLoka — Sistem Informasi Pengelolaan Transportasi Lokal')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=DM+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-slate-900 min-h-screen flex flex-col">
    <header id="site-navbar" class="site-nav no-print fixed top-0 left-0 right-0 z-50 border-b border-slate-200/80 bg-white/95 backdrop-blur-sm">
        <div class="max-w-7xl mx-auto px-6 lg:px-10 h-16 flex items-center justify-between gap-6">
            <a href="{{ route('home') }}" class="flex items-center gap-3 text-slate-900 no-underline">
                <img src="{{ asset('images/transloka-mark.svg') }}" alt="Logo TransLoka" class="w-8 h-8">
                <span class="text-sm font-semibold tracking-[0.14em] uppercase text-slate-900">TransLoka</span>
            </a>

            <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-7">
                <a href="{{ route('home') }}" class="text-sm {{ request()->routeIs('home') ? 'text-slate-950 font-semibold' : 'text-slate-600 hover:text-slate-950' }} transition-colors">Beranda</a>
                <a href="{{ route('routes.public') }}" class="text-sm {{ request()->routeIs('routes.public') ? 'text-slate-950 font-semibold' : 'text-slate-600 hover:text-slate-950' }} transition-colors">Rute dan Tarif</a>
                <a href="{{ route('schedules.public') }}" class="text-sm {{ request()->routeIs('schedules.public') ? 'text-slate-950 font-semibold' : 'text-slate-600 hover:text-slate-950' }} transition-colors">Jadwal Keberangkatan</a>
                <a href="{{ route('bookings.lookup') }}" class="text-sm {{ request()->routeIs('bookings.lookup') || request()->routeIs('bookings.show') ? 'text-slate-950 font-semibold' : 'text-slate-600 hover:text-slate-950' }} transition-colors">Cek Tiket</a>
                <a href="{{ route('reports.page') }}" class="text-sm {{ request()->routeIs('reports.page') ? 'text-slate-950 font-semibold' : 'text-slate-600 hover:text-slate-950' }} transition-colors">Laporan Layanan</a>
            </nav>

            <div class="hidden md:flex items-center gap-3">
                @auth
                    @if(auth()->user()->isAdminOrOperator())
                        <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider bg-[#0F1B2D] text-white hover:bg-[#0F766E] transition-colors">
                            Dasbor Pengelola
                        </a>
                    @else
                        <a href="{{ route('bookings.mine') }}" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider border border-slate-300 text-slate-900 hover:bg-slate-100 transition-colors">
                            Tiket Saya
                        </a>
                    @endif
                    <a href="{{ route('profile.edit') }}" class="px-3 py-2 text-xs font-medium text-slate-700 hover:text-slate-950">
                        Profil
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-2 text-xs font-medium text-slate-600 hover:text-slate-950 cursor-pointer">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider border border-slate-300 text-slate-900 hover:bg-slate-100 transition-colors">
                        Masuk
                    </a>
                @endauth
            </div>

            <button id="mobile-menu-toggle" type="button" class="md:hidden inline-flex items-center gap-2 px-3 py-1.5 text-xs font-semibold uppercase tracking-wider border border-slate-300 text-slate-900">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="4" y1="6" x2="20" y2="6" />
                    <line x1="4" y1="12" x2="20" y2="12" />
                    <line x1="4" y1="18" x2="20" y2="18" />
                </svg>
                <span>Menu</span>
            </button>
        </div>

        <div id="mobile-menu-drawer" class="hidden md:hidden border-t border-slate-200 bg-white px-6 py-4 space-y-3">
            <a href="{{ route('home') }}" class="block text-sm text-slate-800 py-1">Beranda</a>
            <a href="{{ route('routes.public') }}" class="block text-sm text-slate-800 py-1">Rute dan Tarif</a>
            <a href="{{ route('schedules.public') }}" class="block text-sm text-slate-800 py-1">Jadwal Keberangkatan</a>
            <a href="{{ route('bookings.lookup') }}" class="block text-sm text-slate-800 py-1">Cek Tiket</a>
            <a href="{{ route('reports.page') }}" class="block text-sm text-slate-800 py-1">Laporan Layanan</a>
            <div class="pt-2 border-t border-slate-200 flex items-center gap-3">
                @auth
                    @if(auth()->user()->isAdminOrOperator())
                        <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider bg-[#0F1B2D] text-white">Dasbor Pengelola</a>
                    @else
                        <a href="{{ route('bookings.mine') }}" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider border border-slate-300 text-slate-900">Tiket Saya</a>
                    @endif
                    <a href="{{ route('profile.edit') }}" class="text-xs font-medium text-slate-700">Profil</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-xs font-medium text-slate-600">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider bg-[#0F1B2D] text-white">Masuk</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1 pt-16">
        @if(session('success'))
            <div class="no-print border-b border-teal-200 bg-teal-50 text-teal-900 px-6 py-3 text-sm">
                <div class="max-w-7xl mx-auto">{{ session('success') }}</div>
            </div>
        @endif

        @if(session('error'))
            <div class="no-print border-b border-rose-200 bg-rose-50 text-rose-900 px-6 py-3 text-sm">
                <div class="max-w-7xl mx-auto">{{ session('error') }}</div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="no-print bg-[#0F1B2D] text-slate-200 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-6 lg:px-10 py-16">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-12 border-b border-slate-800">
                <div class="md:col-span-5">
                    <h2 class="text-3xl font-normal text-white tracking-tight mb-3">TransLoka</h2>
                    <p class="text-sm leading-relaxed text-slate-400 max-w-md">
                        Sistem informasi terpadu untuk pengelolaan jaringan trayek, penjadwalan armada, serta pemesanan tiket transportasi lokal perkotaan berbasis PHP Laravel dan MySQL.
                    </p>
                </div>

                <div class="md:col-span-3">
                    <h3 class="font-sans text-xs font-semibold uppercase tracking-[0.14em] text-slate-400 mb-4">Layanan Penumpang</h3>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('routes.public') }}" class="text-slate-300 hover:text-white transition-colors">Direktori Rute dan Tarif</a></li>
                        <li><a href="{{ route('schedules.public') }}" class="text-slate-300 hover:text-white transition-colors">Pencarian Jadwal Berangkat</a></li>
                        <li><a href="{{ route('bookings.lookup') }}" class="text-slate-300 hover:text-white transition-colors">Verifikasi Kode Tiket</a></li>
                        <li><a href="{{ route('reports.page') }}" class="text-slate-300 hover:text-white transition-colors">Pengaduan dan Masukan</a></li>
                    </ul>
                </div>

                <div class="md:col-span-4">
                    <h3 class="font-sans text-xs font-semibold uppercase tracking-[0.14em] text-slate-400 mb-4">Operasional dan Pengelola</h3>
                    <ul class="space-y-2.5 text-sm text-slate-300">
                        <li>Pusat Kendali: Terminal Andalas, Kota Gorontalo</li>
                        <li>Jam Layanan Loket: 05.30 hingga 21.00 WITA</li>
                        <li>
                            <a href="{{ route('login') }}" class="text-teal-300 hover:text-teal-200 underline underline-offset-4">
                                Masuk ke Panel Operator dan Admin
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-xs text-slate-400">
                <span>TransLoka — Sistem Informasi Pengelolaan Transportasi Lokal</span>
                <span>Tugas Besar Pemrograman Web Berbasis Framework</span>
            </div>
        </div>
    </footer>
</body>
</html>
