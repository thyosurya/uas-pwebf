@extends('layouts.public')

@section('title', 'TransLoka — Sistem Informasi Pengelolaan Transportasi Lokal')

@section('content')
    {{-- Split Hero Editorial Layout --}}
    <section class="grid grid-cols-1 lg:grid-cols-2 min-h-[calc(100vh-4rem)] bg-white border-b border-slate-200">
        <div class="flex flex-col justify-between px-6 sm:px-10 lg:px-16 py-12 lg:py-16">
            <div class="max-w-xl my-auto">
                <h1 class="text-5xl sm:text-6xl lg:text-[4.25rem] font-normal leading-[1.06] tracking-tight text-slate-950">
                    Sistem Pengelolaan Transportasi Lokal
                </h1>

                <div class="w-12 h-0.5 bg-[#0F766E] my-7"></div>

                <p class="text-base leading-relaxed text-slate-600 max-w-lg">
                    Pusat informasi trayek angkutan kota, bentor listrik, mikrobus, dan shuttle bandara. Kelola jadwal keberangkatan, pantau ketersediaan kursi, serta terbitkan tiket perjalanan berbasis kode QR dari satu sistem terpadu.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="{{ route('schedules.public') }}" class="px-6 py-3 text-sm font-medium bg-[#0F1B2D] text-white hover:bg-[#0F766E] transition-colors">
                        Lihat Jadwal Keberangkatan
                    </a>
                    <a href="{{ route('routes.public') }}" class="px-6 py-3 text-sm font-medium border border-slate-300 text-slate-900 hover:bg-slate-100 transition-colors">
                        Telusuri Rute dan Tarif
                    </a>
                </div>
            </div>

            <div class="mt-12 pt-8 border-t border-slate-200 grid grid-cols-2 sm:grid-cols-4 gap-6">
                <div>
                    <div class="text-xs uppercase tracking-[0.12em] text-slate-500">Rute Aktif</div>
                    <div class="font-serif text-3xl font-medium text-slate-950 mt-1">{{ $stats['active_routes'] }}</div>
                </div>
                <div>
                    <div class="text-xs uppercase tracking-[0.12em] text-slate-500">Armada Beroperasi</div>
                    <div class="font-serif text-3xl font-medium text-slate-950 mt-1">{{ $stats['operating_vehicles'] }}</div>
                </div>
                <div>
                    <div class="text-xs uppercase tracking-[0.12em] text-slate-500">Terminal dan Halte</div>
                    <div class="font-serif text-3xl font-medium text-slate-950 mt-1">{{ $stats['active_terminals'] }}</div>
                </div>
                <div>
                    <div class="text-xs uppercase tracking-[0.12em] text-slate-500">Jadwal Tersedia</div>
                    <div class="font-serif text-3xl font-medium text-slate-950 mt-1">{{ $stats['upcoming_schedules'] }}</div>
                </div>
            </div>
        </div>

        <div class="bg-[#0F1B2D] text-slate-100 px-6 sm:px-10 lg:px-14 py-12 lg:py-16 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between border-b border-slate-700/80 pb-4">
                    <h2 class="text-2xl font-normal text-white">Peta Skematik Koridor Lokal</h2>
                    <span class="font-mono text-xs text-teal-300">GORONTALO</span>
                </div>

                {{-- Architectural SVG Network Schematic (Sharp lines, zero glows, zero dithering) --}}
                <div class="my-6 border border-slate-800 bg-[#0A1320] p-5" id="schematic-map-wrapper" data-routes='@json($schematicRoutes)'>
                    <div class="text-xs text-slate-400 mb-3">Pilih titik simpul atau jalur koridor untuk melihat informasi trayek dan tarif.</div>
                    <svg viewBox="0 0 560 240" class="w-full h-auto" role="img" aria-label="Skema jaringan koridor transportasi lokal">
                        <line data-corridor-code="TK-02" x1="60" y1="120" x2="220" y2="120" stroke="#1D4ED8" stroke-width="4" class="cursor-pointer hover:opacity-80" />
                        <line data-corridor-code="TK-01" x1="220" y1="120" x2="380" y2="60" stroke="#0F766E" stroke-width="4" class="cursor-pointer hover:opacity-80" />
                        <line data-corridor-code="MK-01" x1="220" y1="120" x2="380" y2="180" stroke="#0E7490" stroke-width="4" class="cursor-pointer hover:opacity-80" />
                        <line data-corridor-code="SH-01" x1="380" y1="180" x2="500" y2="180" stroke="#1E3A8A" stroke-width="4" class="cursor-pointer hover:opacity-80" />
                        <line data-corridor-code="BL-01" x1="220" y1="120" x2="220" y2="45" stroke="#B45309" stroke-width="3" stroke-dasharray="5 4" class="cursor-pointer hover:opacity-80" />

                        <circle data-station-route="TK-02" cx="60" cy="120" r="7" fill="#F8FAFC" stroke="#1D4ED8" stroke-width="3" class="cursor-pointer" />
                        <circle data-station-route="TK-01" cx="220" cy="120" r="8" fill="#F8FAFC" stroke="#0F766E" stroke-width="3" class="cursor-pointer" />
                        <circle data-station-route="BL-01" cx="220" cy="45" r="6" fill="#F8FAFC" stroke="#B45309" stroke-width="2.5" class="cursor-pointer" />
                        <circle data-station-route="TK-01" cx="380" cy="60" r="7" fill="#F8FAFC" stroke="#0F766E" stroke-width="3" class="cursor-pointer" />
                        <circle data-station-route="MK-01" cx="380" cy="180" r="7" fill="#F8FAFC" stroke="#0E7490" stroke-width="3" class="cursor-pointer" />
                        <circle data-station-route="SH-01" cx="500" cy="180" r="7" fill="#F8FAFC" stroke="#1E3A8A" stroke-width="3" class="cursor-pointer" />

                        <text x="60" y="148" text-anchor="middle" fill="#CBD5E1" font-size="11" font-family="DM Sans, sans-serif">Pelabuhan</text>
                        <text x="220" y="148" text-anchor="middle" fill="#FFFFFF" font-size="11" font-weight="600" font-family="DM Sans, sans-serif">Terminal Andalas</text>
                        <text x="220" y="28" text-anchor="middle" fill="#FCD34D" font-size="11" font-family="DM Sans, sans-serif">Kawasan Otanaha</text>
                        <text x="380" y="42" text-anchor="middle" fill="#CBD5E1" font-size="11" font-family="DM Sans, sans-serif">Kampus UNG</text>
                        <text x="380" y="206" text-anchor="middle" fill="#CBD5E1" font-size="11" font-family="DM Sans, sans-serif">Terminal Limboto</text>
                        <text x="500" y="206" text-anchor="middle" fill="#CBD5E1" font-size="11" font-family="DM Sans, sans-serif">Bandara</text>
                    </svg>

                    <div class="mt-4 pt-4 border-t border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <span id="schematic-route-code" class="font-mono text-xs px-2 py-0.5 bg-[#0F766E] text-white">{{ $schematicRoutes->first()['code'] ?? 'TK-01' }}</span>
                                <span id="schematic-route-category" class="text-xs text-slate-400">{{ $schematicRoutes->first()['category'] ?? 'Angkot' }}</span>
                            </div>
                            <div id="schematic-route-name" class="text-sm font-medium text-white mt-1 truncate">{{ $schematicRoutes->first()['name'] ?? 'Pilih koridor pada skema' }}</div>
                            <div id="schematic-route-meta" class="text-xs text-slate-400 mt-0.5">
                                @if($schematicRoutes->isNotEmpty())
                                    {{ $schematicRoutes->first()['origin'] }} ke {{ $schematicRoutes->first()['destination'] }} — {{ $schematicRoutes->first()['formatted_fare'] }} ({{ $schematicRoutes->first()['estimated_minutes'] }} menit)
                                @endif
                            </div>
                        </div>
                        <a id="schematic-route-link" href="{{ $schematicRoutes->first()['schedule_url'] ?? route('schedules.public') }}" class="shrink-0 px-4 py-2 text-xs font-medium border border-slate-600 text-white hover:border-teal-400 hover:text-teal-200 transition-colors">
                            Lihat Jadwal Koridor
                        </a>
                    </div>
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-sans text-xs font-semibold uppercase tracking-[0.14em] text-slate-400">Keberangkatan Berikutnya</h3>
                    <a href="{{ route('schedules.public') }}" class="text-xs text-teal-300 hover:text-teal-200 underline underline-offset-4">Semua jadwal</a>
                </div>

                <div class="divide-y divide-slate-800 border-t border-b border-slate-800">
                    @forelse($upcomingSchedules->take(4) as $schedule)
                        <div class="py-3 flex items-center justify-between gap-4 text-sm">
                            <div class="min-w-0">
                                <div class="font-medium text-white truncate">
                                    <span class="font-mono text-xs text-teal-300 mr-2">{{ $schedule->transitRoute->code }}</span>
                                    {{ $schedule->transitRoute->originTerminal->name }} ke {{ $schedule->transitRoute->destinationTerminal->name }}
                                </div>
                                <div class="text-xs text-slate-400 mt-0.5">
                                    {{ $schedule->vehicle->category }} {{ $schedule->vehicle->unit_code }} — Sisa {{ $schedule->available_seats }} kursi
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <div class="font-mono text-sm text-white">{{ substr($schedule->departure_time, 0, 5) }}</div>
                                <div class="text-xs text-slate-400">{{ $schedule->departure_date->format('d/m') }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="py-6 text-sm text-slate-400">Belum ada jadwal keberangkatan mendatang yang terdaftar.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    {{-- Pencarian Cepat dan Jadwal Keberangkatan --}}
    <section class="bg-[#F4F6F9] py-20 px-6 sm:px-10 border-b border-slate-200">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
                <div>
                    <h2 class="text-4xl font-normal text-slate-950">Jadwal Keberangkatan Terdekat</h2>
                    <p class="text-sm text-slate-600 mt-2 max-w-2xl">
                        Pilih terminal asal, tujuan, atau kategori angkutan untuk memeriksa jadwal yang tersedia dan melakukan pemesanan kursi.
                    </p>
                </div>
                <a href="{{ route('schedules.public') }}" class="text-sm font-medium text-slate-900 underline underline-offset-4 hover:text-[#0F766E]">
                    Buka pencari jadwal lengkap
                </a>
            </div>

            <form action="{{ route('schedules.public') }}" method="GET" class="bg-white border border-slate-200 p-5 mb-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                <div>
                    <label for="home_origin" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Terminal Asal</label>
                    <select id="home_origin" name="origin_id" class="w-full border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-[#0F766E]">
                        <option value="">Semua terminal asal</option>
                        @foreach($terminals as $terminal)
                            <option value="{{ $terminal->id }}">{{ $terminal->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="home_destination" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Terminal Tujuan</label>
                    <select id="home_destination" name="destination_id" class="w-full border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-[#0F766E]">
                        <option value="">Semua terminal tujuan</option>
                        @foreach($terminals as $terminal)
                            <option value="{{ $terminal->id }}">{{ $terminal->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="home_category" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Jenis Angkutan</label>
                    <select id="home_category" name="category" class="w-full border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-[#0F766E]">
                        <option value="">Semua jenis armada</option>
                        <option value="Angkot">Angkot</option>
                        <option value="Bentor Listrik">Bentor Listrik</option>
                        <option value="Mikrobus">Mikrobus</option>
                        <option value="Shuttle">Shuttle</option>
                    </select>
                </div>
                <div>
                    <label for="home_date" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Tanggal Berangkat</label>
                    <input id="home_date" type="date" name="date" value="{{ now()->toDateString() }}" class="w-full border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-[#0F766E]">
                </div>
                <div>
                    <button type="submit" class="w-full px-5 py-2.5 text-sm font-medium bg-[#0F1B2D] text-white hover:bg-[#0F766E] transition-colors cursor-pointer">
                        Cari Jadwal
                    </button>
                </div>
            </form>

            <div class="bg-white border border-slate-200 overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-600">
                            <th class="px-4 py-3.5">Kode</th>
                            <th class="px-4 py-3.5">Rute Perjalanan</th>
                            <th class="px-4 py-3.5">Armada</th>
                            <th class="px-4 py-3.5">Berangkat</th>
                            <th class="px-4 py-3.5">Tarif</th>
                            <th class="px-4 py-3.5">Sisa Kursi</th>
                            <th class="px-4 py-3.5 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-sm">
                        @forelse($upcomingSchedules as $schedule)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-4 py-4 font-mono text-xs text-slate-700 whitespace-nowrap">{{ $schedule->schedule_code }}</td>
                                <td class="px-4 py-4">
                                    <div class="font-medium text-slate-900">{{ $schedule->transitRoute->code }} — {{ $schedule->transitRoute->name }}</div>
                                    <div class="text-xs text-slate-600 mt-0.5">{{ $schedule->transitRoute->originTerminal->name }} ke {{ $schedule->transitRoute->destinationTerminal->name }}</div>
                                </td>
                                <td class="px-4 py-4">
                                    <div class="text-slate-900">{{ $schedule->vehicle->category }}</div>
                                    <div class="font-mono text-xs text-slate-500">{{ $schedule->vehicle->unit_code }} ({{ $schedule->vehicle->plate_number }})</div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div class="font-mono font-medium text-slate-900">{{ substr($schedule->departure_time, 0, 5) }} – {{ substr($schedule->arrival_time, 0, 5) }}</div>
                                    <div class="text-xs text-slate-500">{{ $schedule->departure_date->format('d M Y') }}</div>
                                </td>
                                <td class="px-4 py-4 font-medium text-slate-900 whitespace-nowrap">{{ $schedule->transitRoute->formattedFare() }}</td>
                                <td class="px-4 py-4 font-mono text-slate-900 whitespace-nowrap">{{ $schedule->available_seats }} kursi</td>
                                <td class="px-4 py-4 text-right whitespace-nowrap">
                                    @if($schedule->status === 'scheduled' && $schedule->available_seats > 0)
                                        <a href="{{ route('bookings.create', $schedule) }}" class="inline-block px-4 py-2 text-xs font-medium bg-[#0F1B2D] text-white hover:bg-[#0F766E] transition-colors">
                                            Pesan Tiket
                                        </a>
                                    @else
                                        <span class="inline-block px-3 py-1.5 text-xs text-slate-500 border border-slate-200">{{ $schedule->statusLabel() }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-slate-600">Belum ada jadwal keberangkatan yang tersedia saat ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- Split Editorial Directory Rute & Tarif (Sticky Left + Hairline List Right) --}}
    <section id="rute" class="bg-white py-24 px-6 sm:px-10 border-b border-slate-200">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
            <div class="lg:col-span-5 lg:sticky lg:top-24">
                <h2 class="text-4xl sm:text-5xl font-normal text-slate-950 leading-tight">
                    Jaringan Koridor dan Tarif Resmi
                </h2>
                <p class="text-sm leading-relaxed text-slate-600 mt-5">
                    Setiap koridor lokal ditetapkan dengan tarif tetap, daftar titik pemberhentian yang jelas, serta estimasi waktu tempuh antarterminal agar penumpang dapat merencanakan mobilitas harian dengan terukur.
                </p>
                <div class="mt-8">
                    <a href="{{ route('routes.public') }}" class="inline-block px-5 py-2.5 text-sm font-medium border border-slate-300 text-slate-900 hover:bg-slate-100 transition-colors">
                        Lihat Semua Koridor dan Halte
                    </a>
                </div>
            </div>

            <div class="lg:col-span-7 border-t border-slate-300 divide-y divide-slate-200">
                @foreach($routes as $route)
                    <div class="py-7 flex flex-col sm:flex-row sm:items-start justify-between gap-6">
                        <div class="space-y-2 max-w-xl">
                            <div class="flex flex-wrap items-center gap-3">
                                <span class="font-mono text-xs font-medium px-2.5 py-1 text-white" style="background-color: {{ $route->corridor_color }}">
                                    {{ $route->code }}
                                </span>
                                <span class="text-xs font-medium uppercase tracking-wider text-slate-500">{{ $route->vehicle_category }}</span>
                            </div>
                            <h3 class="text-2xl font-medium text-slate-950">{{ $route->name }}</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">{{ $route->description }}</p>
                            @if(!empty($route->stops))
                                <p class="text-xs text-slate-500 pt-1">
                                    Titik singgah: {{ implode(', ', $route->stops) }}
                                </p>
                            @endif
                        </div>

                        <div class="sm:text-right shrink-0">
                            <div class="font-serif text-2xl font-medium text-slate-950">{{ $route->formattedFare() }}</div>
                            <div class="text-xs text-slate-500 mt-1">{{ $route->distance_km }} km, sekitar {{ $route->estimated_minutes }} menit</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Architectural 4-Column Hairline Grid for Active Fleet (No cards, no section numbers, no pulsing dots) --}}
    <section id="armada" class="bg-[#F4F6F9] py-24 px-6 sm:px-10 border-b border-slate-200">
        <div class="max-w-7xl mx-auto">
            <div class="max-w-2xl mb-12">
                <h2 class="text-4xl font-normal text-slate-950">Armada dan Pengemudi Bertugas</h2>
                <p class="text-sm text-slate-600 mt-3 leading-relaxed">
                    Daftar unit kendaraan yang terdaftar dalam pengawasan operasional TransLoka beserta kapasitas penumpang dan pengemudi penanggung jawab.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 border-t border-l border-slate-300 bg-white">
                @foreach($vehicles as $vehicle)
                    <div class="p-6 border-r border-b border-slate-300 flex flex-col justify-between gap-5">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="font-mono text-xs font-semibold text-slate-900">{{ $vehicle->unit_code }}</span>
                                <span class="text-xs px-2 py-0.5 border {{ $vehicle->status === 'operating' ? 'border-teal-300 bg-teal-50 text-teal-800' : ($vehicle->status === 'maintenance' ? 'border-amber-300 bg-amber-50 text-amber-800' : 'border-slate-300 bg-slate-100 text-slate-700') }}">
                                    {{ $vehicle->statusLabel() }}
                                </span>
                            </div>
                            <h3 class="text-xl font-medium text-slate-950">{{ $vehicle->brand_model }}</h3>
                            <div class="font-mono text-xs text-slate-600 mt-1">{{ $vehicle->plate_number }} — {{ $vehicle->category }}</div>
                        </div>

                        <div class="pt-4 border-t border-slate-200 text-xs text-slate-600 space-y-1">
                            <div>Kapasitas: <span class="font-medium text-slate-900">{{ $vehicle->seat_capacity }} penumpang</span></div>
                            <div>Pengemudi: <span class="font-medium text-slate-900">{{ $vehicle->driver?->name ?? 'Belum ditugaskan' }}</span></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Verifikasi Tiket dan Laporan Layanan --}}
    <section class="bg-white py-20 px-6 sm:px-10">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12">
            <div class="border border-slate-200 p-8">
                <h2 class="text-3xl font-normal text-slate-950">Periksa Status Tiket Perjalanan</h2>
                <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                    Masukkan kode pemesanan yang diterbitkan saat pemesanan untuk membuka kembali tiket elektronik dan kode QR keberangkatan Anda.
                </p>
                <form action="{{ route('bookings.lookup') }}" method="GET" class="mt-6 flex flex-col sm:flex-row gap-3">
                    <input type="text" name="booking_code" placeholder="Contoh: TLK-261205-1002" required class="flex-1 border border-slate-300 px-3.5 py-2.5 text-sm font-mono uppercase text-slate-900 focus:outline-none focus:border-[#0F766E]">
                    <button type="submit" class="px-6 py-2.5 text-sm font-medium bg-[#0F1B2D] text-white hover:bg-[#0F766E] transition-colors cursor-pointer">
                        Periksa Tiket
                    </button>
                </form>
            </div>

            <div class="border border-slate-200 p-8 flex flex-col justify-between">
                <div>
                    <h2 class="text-3xl font-normal text-slate-950">Pelaporan Kondisi Layanan</h2>
                    <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                        Sampaikan laporan ketepatan waktu, kebersihan armada, atau kelengkapan fasilitas halte agar operator dapat melakukan evaluasi dan tindak lanjut secara tercatat.
                    </p>
                </div>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('reports.page') }}" class="px-6 py-2.5 text-sm font-medium border border-slate-300 text-slate-900 hover:bg-slate-100 transition-colors">
                        Kirim Laporan Layanan
                    </a>
                    <a href="{{ route('login') }}" class="px-6 py-2.5 text-sm font-medium text-[#0F766E] hover:underline underline-offset-4">
                        Masuk Sebagai Operator
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
