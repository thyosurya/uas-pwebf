@extends('layouts.public')

@section('title', 'Direktori Rute dan Tarif — TransLoka')

@section('content')
    <section class="bg-[#F4F6F9] border-b border-slate-200 py-14 px-6 sm:px-10">
        <div class="max-w-7xl mx-auto">
            <h1 class="text-4xl sm:text-5xl font-normal text-slate-950">Direktori Rute, Halte, dan Tarif Resmi</h1>
            <p class="text-sm text-slate-600 mt-2 max-w-2xl">
                Informasi lengkap mengenai trayek aktif, daftar halte pemberhentian yang dilalui, jarak tempuh, serta tarif resmi yang berlaku untuk seluruh layanan lokal.
            </p>
        </div>
    </section>

    <section class="py-12 px-6 sm:px-10 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto">
            {{-- Kalkulator Estimasi Tarif dan Waktu Tempuh --}}
            @if($routes->isNotEmpty())
                <div class="border border-slate-200 bg-[#F4F6F9] p-6 mb-8" id="fare-estimator-panel">
                    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                        <div class="flex-1 grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
                            <div class="sm:col-span-2">
                                <label for="estimator_route" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Kalkulator Estimasi Tarif Koridor</label>
                                <select id="estimator_route" class="w-full border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900">
                                    @foreach($routes as $r)
                                        <option
                                            value="{{ $r->id }}"
                                            data-fare="{{ $r->fare }}"
                                            data-distance="{{ $r->distance_km }}"
                                            data-minutes="{{ $r->estimated_minutes }}"
                                            data-stops="{{ implode(', ', $r->stops ?? []) }}"
                                            data-schedule-url="{{ route('schedules.public', ['origin_id' => $r->origin_terminal_id, 'destination_id' => $r->destination_terminal_id]) }}"
                                        >
                                            {{ $r->code }} — {{ $r->name }} ({{ $r->formattedFare() }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="estimator_seats" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Jumlah Penumpang</label>
                                <input id="estimator_seats" type="number" min="1" max="10" value="1" class="w-full border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-mono text-slate-900">
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-6 lg:border-l lg:border-slate-300 lg:pl-6">
                            <div>
                                <div class="text-xs text-slate-500">Estimasi Total Tarif</div>
                                <div id="estimator_total_fare" class="font-serif text-3xl font-medium text-slate-950">{{ $routes->first()->formattedFare() }}</div>
                            </div>
                            <div>
                                <div class="text-xs text-slate-500">Jarak dan Durasi</div>
                                <div id="estimator_trip_meta" class="text-sm font-medium text-slate-900">{{ $routes->first()->distance_km }} km, {{ $routes->first()->estimated_minutes }} menit</div>
                            </div>
                            <a id="estimator_book_link" href="{{ route('schedules.public', ['origin_id' => $routes->first()->origin_terminal_id, 'destination_id' => $routes->first()->destination_terminal_id]) }}" class="px-5 py-2.5 text-xs font-semibold uppercase tracking-wider bg-[#0F1B2D] text-white hover:bg-[#0F766E] transition-colors">
                                Cek Jadwal
                            </a>
                        </div>
                    </div>
                    <div id="estimator_stops_text" class="text-xs text-slate-600 mt-3 pt-3 border-t border-slate-200">
                        Titik singgah: {{ implode(', ', $routes->first()->stops ?? []) }}
                    </div>
                </div>
            @endif

            <form action="{{ route('routes.public') }}" method="GET" class="flex flex-wrap items-end gap-4 pb-8 border-b border-slate-200">
                <div class="min-w-[220px] flex-1">
                    <label for="route_q" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Cari Koridor atau Tujuan</label>
                    <input id="route_q" type="text" name="q" value="{{ request('q') }}" placeholder="Contoh: Kampus UNG, Limboto, TK-01" class="w-full border border-slate-300 px-3.5 py-2 text-sm text-slate-900">
                </div>
                <div class="min-w-[200px]">
                    <label for="route_category" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Jenis Armada</label>
                    <select id="route_category" name="category" class="w-full border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900">
                        <option value="">Semua jenis armada</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="px-5 py-2 text-sm font-medium bg-[#0F1B2D] text-white hover:bg-[#0F766E] transition-colors cursor-pointer">
                    Saring Rute
                </button>
                @if(request()->filled('q') || request()->filled('category'))
                    <a href="{{ route('routes.public') }}" class="px-4 py-2 text-sm border border-slate-300 text-slate-700 hover:bg-slate-100">Reset</a>
                @endif
            </form>

            <div class="divide-y divide-slate-200">
                @forelse($routes as $route)
                    <div class="py-8 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                        <div class="lg:col-span-3 space-y-2">
                            <span class="inline-block font-mono text-xs font-medium px-3 py-1 text-white" style="background-color: {{ $route->corridor_color }}">
                                {{ $route->code }}
                            </span>
                            <div class="text-sm font-medium text-slate-900">{{ $route->vehicle_category }}</div>
                            <div class="font-serif text-3xl font-medium text-slate-950">{{ $route->formattedFare() }}</div>
                            <div class="text-xs text-slate-500">{{ $route->distance_km }} km, estimasi {{ $route->estimated_minutes }} menit</div>
                        </div>

                        <div class="lg:col-span-6 space-y-3">
                            <h2 class="text-2xl font-medium text-slate-950">{{ $route->name }}</h2>
                            <div class="text-sm text-slate-700">
                                Keberangkatan dari <span class="font-medium text-slate-950">{{ $route->originTerminal->name }}</span> menuju <span class="font-medium text-slate-950">{{ $route->destinationTerminal->name }}</span>
                            </div>
                            <p class="text-sm text-slate-600 leading-relaxed">{{ $route->description }}</p>

                            @if(!empty($route->stops))
                                <div class="pt-2">
                                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">Urutan Halte dan Titik Singgah</div>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($route->stops as $stop)
                                            <span class="px-2.5 py-1 text-xs border border-slate-200 bg-slate-50 text-slate-700">{{ $stop }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="lg:col-span-3 lg:text-right">
                            <a href="{{ route('schedules.public', ['origin_id' => $route->origin_terminal_id, 'destination_id' => $route->destination_terminal_id]) }}" class="inline-block px-5 py-2.5 text-sm font-medium bg-[#0F1B2D] text-white hover:bg-[#0F766E] transition-colors">
                                Lihat Jadwal Koridor
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="py-12 text-center text-slate-600 text-sm">Tidak ada rute yang sesuai dengan pencarian Anda.</div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="py-16 px-6 sm:px-10 bg-[#F4F6F9]">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-3xl font-normal text-slate-950 mb-8">Daftar Terminal dan Halte Terhubung</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 border-t border-l border-slate-300 bg-white">
                @foreach($terminals as $terminal)
                    <div class="p-5 border-r border-b border-slate-300">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="font-mono text-xs text-slate-600">{{ $terminal->code }}</span>
                            <span class="text-xs uppercase tracking-wider text-[#0F766E] font-medium">{{ $terminal->type }}</span>
                        </div>
                        <h3 class="text-xl font-medium text-slate-950">{{ $terminal->name }}</h3>
                        <p class="text-xs text-slate-600 mt-1">{{ $terminal->district }}</p>
                        <p class="text-xs text-slate-500 mt-2 leading-relaxed">{{ $terminal->address }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
