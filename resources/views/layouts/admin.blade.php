<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0F1B2D">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>@yield('title', 'Panel Pengelola — TransLoka')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=DM+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F4F6F9] text-slate-900 min-h-screen flex flex-col lg:flex-row">
    <aside class="no-print w-full lg:w-64 bg-[#0F1B2D] text-slate-200 shrink-0 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-slate-800">
        <div>
            <div class="px-6 py-5 border-b border-slate-800 flex items-center justify-between">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 text-white">
                    <img src="{{ asset('images/transloka-mark.svg') }}" alt="Logo TransLoka" class="w-8 h-8">
                    <div>
                        <div class="text-sm font-semibold tracking-wider uppercase">TransLoka</div>
                        <div class="text-[11px] text-slate-400">Panel Operasional</div>
                    </div>
                </a>
                <a href="{{ route('home') }}" class="text-xs text-slate-400 hover:text-white underline underline-offset-4 lg:hidden">Beranda</a>
            </div>

            <nav aria-label="Navigasi admin" class="p-4 space-y-1 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2.5 {{ request()->routeIs('admin.dashboard') ? 'bg-[#0F766E] text-white font-medium' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }} transition-colors">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="3" width="7" height="7" />
                        <rect x="14" y="3" width="7" height="7" />
                        <rect x="14" y="14" width="7" height="7" />
                        <rect x="3" y="14" width="7" height="7" />
                    </svg>
                    <span>Ringkasan Operasional</span>
                </a>
                <a href="{{ route('admin.schedules.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 {{ request()->routeIs('admin.schedules.*') ? 'bg-[#0F766E] text-white font-medium' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }} transition-colors">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <polyline points="12 7 12 12 15 14" />
                    </svg>
                    <span>Jadwal Keberangkatan</span>
                </a>
                <a href="{{ route('admin.bookings.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 {{ request()->routeIs('admin.bookings.*') ? 'bg-[#0F766E] text-white font-medium' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }} transition-colors">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z" />
                        <path d="M13 5v2" /><path d="M13 17v2" /><path d="M13 11v2" />
                    </svg>
                    <span>Pemesanan dan Tiket</span>
                </a>
                <a href="{{ route('admin.routes.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 {{ request()->routeIs('admin.routes.*') ? 'bg-[#0F766E] text-white font-medium' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }} transition-colors">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="6" cy="19" r="3" />
                        <path d="M9 19h8.5a3.5 3.5 0 0 0 0-7h-11a3.5 3.5 0 0 1 0-7H15" />
                        <circle cx="18" cy="5" r="3" />
                    </svg>
                    <span>Rute dan Tarif</span>
                </a>
                <a href="{{ route('admin.terminals.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 {{ request()->routeIs('admin.terminals.*') ? 'bg-[#0F766E] text-white font-medium' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }} transition-colors">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                        <circle cx="12" cy="10" r="3" />
                    </svg>
                    <span>Terminal dan Halte</span>
                </a>
                <a href="{{ route('admin.vehicles.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 {{ request()->routeIs('admin.vehicles.*') ? 'bg-[#0F766E] text-white font-medium' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }} transition-colors">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M8 6v6" /><path d="M15 6v6" /><path d="M2 12h19.6" />
                        <path d="M18 18h3s.5-1.7.8-2.8c.1-.4.2-.8.2-1.2 0-.4-.1-.8-.2-1.2l-1.4-5C20.1 6.8 19.1 6 18 6H4a2 2 0 0 0-2 2v10h3" />
                        <circle cx="7" cy="18" r="2" /><path d="M9 18h5" /><circle cx="16" cy="18" r="2" />
                    </svg>
                    <span>Data Armada</span>
                </a>
                <a href="{{ route('admin.drivers.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 {{ request()->routeIs('admin.drivers.*') ? 'bg-[#0F766E] text-white font-medium' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }} transition-colors">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                    <span>Data Pengemudi</span>
                </a>
                <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 {{ request()->routeIs('admin.reports.*') ? 'bg-[#0F766E] text-white font-medium' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }} transition-colors">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                    </svg>
                    <span>Laporan Penumpang</span>
                </a>
                <a href="{{ route('admin.analytics.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 {{ request()->routeIs('admin.analytics.*') ? 'bg-[#0F766E] text-white font-medium' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }} transition-colors">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="18" y1="20" x2="18" y2="10" />
                        <line x1="12" y1="20" x2="12" y2="4" />
                        <line x1="6" y1="20" x2="6" y2="14" />
                    </svg>
                    <span>Rekap dan Ekspor</span>
                </a>
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.users.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 {{ request()->routeIs('admin.users.*') ? 'bg-[#0F766E] text-white font-medium' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }} transition-colors">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                        </svg>
                        <span>Pengguna Sistem</span>
                    </a>
                @endif
            </nav>
        </div>

        <div class="p-4 border-t border-slate-800 space-y-3">
            <div class="text-xs text-slate-400">
                <div class="text-slate-200 font-medium">{{ auth()->user()->name }}</div>
                <div class="uppercase tracking-wider text-[11px] text-teal-400 mt-0.5">{{ auth()->user()->role }}</div>
            </div>
            <div class="flex items-center justify-between gap-2 pt-2 border-t border-slate-800">
                <a href="{{ route('home') }}" class="text-xs text-slate-300 hover:text-white">Portal Publik</a>
                <a href="{{ route('profile.edit') }}" class="text-xs text-slate-300 hover:text-white">Profil</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-xs text-rose-300 hover:text-rose-200 cursor-pointer">Keluar</button>
                </form>
            </div>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-slate-200 px-6 lg:px-10 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-2xl lg:text-3xl font-medium text-slate-900">@yield('page_title', 'Dasbor Operasional')</h1>
                @hasSection('page_subtitle')
                    <p class="text-sm text-slate-600 mt-0.5">@yield('page_subtitle')</p>
                @endif
            </div>
            <div class="flex items-center gap-3">
                @yield('header_actions')
            </div>
        </header>

        <main class="flex-1 p-6 lg:p-10 space-y-6">
            @if(session('success'))
                <div class="border border-teal-200 bg-teal-50 text-teal-900 px-4 py-3 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="border border-rose-200 bg-rose-50 text-rose-900 px-4 py-3 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="border border-rose-200 bg-rose-50 text-rose-900 px-4 py-3 text-sm">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
