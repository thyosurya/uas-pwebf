@extends('layouts.public')

@section('title', 'Jadwal Keberangkatan — TransLoka')

@section('content')
    <section class="bg-[#F4F6F9] border-b border-slate-200 py-14 px-6 sm:px-10">
        <div class="max-w-7xl mx-auto">
            <h1 class="text-4xl sm:text-5xl font-normal text-slate-950">Jadwal Keberangkatan Transportasi Lokal</h1>
            <p class="text-sm text-slate-600 mt-2 max-w-2xl">
                Saring jadwal keberangkatan berdasarkan terminal asal, tujuan, jenis armada, atau tanggal perjalanan. Pembaruan hasil pencarian berlangsung secara dinamis tanpa memuat ulang halaman.
            </p>
        </div>
    </section>

    <section class="py-12 px-6 sm:px-10 bg-white">
        <div class="max-w-7xl mx-auto space-y-6">
            <form id="schedule-ajax-filter" action="{{ route('schedules.public') }}" method="GET" class="border border-slate-200 bg-[#F4F6F9] p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4 items-end">
                <div>
                    <label for="filter_origin" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Terminal Asal</label>
                    <select id="filter_origin" name="origin_id" class="w-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900">
                        <option value="">Semua asal</option>
                        @foreach($terminals as $terminal)
                            <option value="{{ $terminal->id }}" @selected(request('origin_id') == $terminal->id)>{{ $terminal->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="filter_destination" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Terminal Tujuan</label>
                    <select id="filter_destination" name="destination_id" class="w-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900">
                        <option value="">Semua tujuan</option>
                        @foreach($terminals as $terminal)
                            <option value="{{ $terminal->id }}" @selected(request('destination_id') == $terminal->id)>{{ $terminal->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="filter_category" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Kategori Armada</label>
                    <select id="filter_category" name="category" class="w-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900">
                        <option value="">Semua kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="filter_date" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Tanggal</label>
                    <input id="filter_date" type="date" name="date" value="{{ request('date') }}" class="w-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900">
                </div>

                <div>
                    <label for="filter_q" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Kata Kunci</label>
                    <input id="filter_q" type="text" name="q" value="{{ request('q') }}" placeholder="Kode atau nama rute" class="w-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900">
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="flex-1 px-4 py-2 text-sm font-medium bg-[#0F1B2D] text-white hover:bg-[#0F766E] transition-colors cursor-pointer">
                        Terapkan
                    </button>
                    <a href="{{ route('schedules.public') }}" class="px-3 py-2 text-sm border border-slate-300 bg-white text-slate-700 hover:bg-slate-100">
                        Reset
                    </a>
                </div>
            </form>

            <div class="flex items-center justify-between text-xs text-slate-600">
                <span id="schedule-count-label">{{ $schedules->count() }} jadwal ditemukan</span>
                <span>Klik Pesan Tiket pada jadwal yang berstatus Terjadwal untuk memilih jumlah kursi.</span>
            </div>

            <div class="border border-slate-200 overflow-x-auto bg-white">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-600">
                            <th class="px-4 py-3.5">Kode</th>
                            <th class="px-4 py-3.5">Koridor dan Rute</th>
                            <th class="px-4 py-3.5">Armada</th>
                            <th class="px-4 py-3.5">Waktu</th>
                            <th class="px-4 py-3.5">Tarif</th>
                            <th class="px-4 py-3.5">Sisa Kursi</th>
                            <th class="px-4 py-3.5 text-right">Status dan Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="schedule-results-body" class="divide-y divide-slate-200 text-sm">
                        @forelse($schedules as $schedule)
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
                                <td class="px-4 py-4 whitespace-nowrap text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <span class="inline-block px-2.5 py-1 text-xs font-medium border {{ $schedule->status === 'scheduled' ? 'bg-teal-50 text-teal-800 border-teal-200' : ($schedule->status === 'departed' ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-slate-100 text-slate-700 border-slate-200') }}">
                                            {{ $schedule->statusLabel() }}
                                        </span>
                                        @if($schedule->status === 'scheduled' && $schedule->available_seats > 0)
                                            <a href="{{ route('bookings.create', $schedule) }}" class="inline-block px-3.5 py-1.5 text-xs font-medium bg-[#0F1B2D] text-white hover:bg-[#0F766E] transition-colors">
                                                Pesan Tiket
                                            </a>
                                        @else
                                            <span class="inline-block px-3.5 py-1.5 text-xs text-slate-400 border border-slate-200">Tutup</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-10 text-center text-slate-600">Tidak ada jadwal keberangkatan yang ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
