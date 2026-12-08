@extends('layouts.admin')

@section('title', 'Ringkasan Operasional — TransLoka')
@section('page_title', 'Ringkasan Operasional')
@section('page_subtitle', 'Pemantauan armada, okupansi rute, pendapatan tiket, dan laporan layanan langsung dari basis data MySQL.')

@section('header_actions')
    <a href="{{ route('admin.schedules.create') }}" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider bg-[#0F1B2D] text-white hover:bg-[#0F766E] transition-colors">
        Tambah Jadwal Baru
    </a>
@endsection

@section('content')
    {{-- Live MySQL Operational Metrics Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 border-t border-l border-slate-300 bg-white">
        <div class="p-6 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pendapatan Lunas</div>
            <div class="font-serif text-3xl font-medium text-slate-950 mt-2">
                Rp {{ number_format($metrics['paid_revenue'], 0, ',', '.') }}
            </div>
            <div class="text-xs text-slate-600 mt-1">Total kursi terjual: {{ $metrics['booked_seats_total'] }} kursi</div>
        </div>

        <div class="p-6 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Armada Beroperasi</div>
            <div class="font-serif text-3xl font-medium text-slate-950 mt-2">
                {{ $metrics['vehicles_operating'] }} dari {{ $metrics['vehicles_total'] }}
            </div>
            <div class="text-xs text-slate-600 mt-1">Pengemudi aktif: {{ $metrics['drivers_active'] }} personel</div>
        </div>

        <div class="p-6 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Jadwal Hari Ini</div>
            <div class="font-serif text-3xl font-medium text-slate-950 mt-2">{{ $metrics['today_schedules'] }}</div>
            <div class="text-xs text-slate-600 mt-1">Pada {{ $metrics['routes_count'] }} koridor aktif dan {{ $metrics['terminals_count'] }} halte</div>
        </div>

        <div class="p-6 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Laporan Perlu Tindak Lanjut</div>
            <div class="font-serif text-3xl font-medium text-slate-950 mt-2">{{ $metrics['open_reports'] }}</div>
            <div class="text-xs text-slate-600 mt-1">
                <a href="{{ route('admin.reports.index') }}" class="text-[#0F766E] underline underline-offset-4">Buka antrean laporan</a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
        {{-- Okupansi Rute --}}
        <div class="xl:col-span-7 bg-white border border-slate-200 p-6">
            <div class="flex items-center justify-between border-b border-slate-200 pb-4 mb-5">
                <h2 class="text-2xl font-normal text-slate-950">Tingkat Okupansi per Koridor</h2>
                <a href="{{ route('admin.routes.index') }}" class="text-xs font-medium text-[#0F766E] underline underline-offset-4">Kelola rute</a>
            </div>

            <div class="space-y-4">
                @foreach($routeSummaries as $summary)
                    <div>
                        <div class="flex items-center justify-between text-sm mb-1.5">
                            <div>
                                <span class="font-mono text-xs font-semibold text-slate-900 mr-2">{{ $summary['code'] }}</span>
                                <span class="text-slate-700">{{ $summary['name'] }}</span>
                            </div>
                            <div class="font-mono text-xs text-slate-600">
                                {{ $summary['booked_seats'] }}/{{ $summary['total_capacity'] }} kursi ({{ $summary['occupancy_pct'] }}%)
                            </div>
                        </div>
                        <div class="w-full h-2.5 bg-slate-100 border border-slate-200">
                            <div class="h-full" style="width: {{ $summary['occupancy_pct'] }}%; background-color: {{ $summary['corridor_color'] }}"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Verifikasi Cepat Check-In Tiket --}}
        <div class="xl:col-span-5 bg-white border border-slate-200 p-6 flex flex-col justify-between">
            <div>
                <h2 class="text-2xl font-normal text-slate-950 border-b border-slate-200 pb-4 mb-5">Verifikasi dan Check-in Tiket</h2>
                <p class="text-sm text-slate-600 mb-4 leading-relaxed">
                    Masukkan kode pemesanan yang tertera pada tiket QR penumpang untuk mencatat pembayaran lunas sekaligus memverifikasi keberangkatan.
                </p>

                <form action="{{ route('admin.bookings.verify') }}" method="POST" class="space-y-3">
                    @csrf
                    <label for="verify_booking_code" class="block text-xs font-semibold uppercase tracking-wider text-slate-600">Kode Pemesanan</label>
                    <div class="flex gap-2">
                        <input id="verify_booking_code" type="text" name="booking_code" placeholder="TLK-261205-1002" required class="flex-1 border border-slate-300 px-3.5 py-2.5 font-mono text-sm uppercase text-slate-900 focus:outline-none focus:border-[#0F766E]">
                        <button type="submit" class="px-5 py-2.5 text-sm font-medium bg-[#0F1B2D] text-white hover:bg-[#0F766E] transition-colors cursor-pointer">
                            Verifikasi
                        </button>
                    </div>
                </form>
            </div>

            <div class="mt-6 pt-5 border-t border-slate-200">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-3">Laporan Layanan Terbaru</div>
                <div class="divide-y divide-slate-200 text-xs">
                    @forelse($recentReports as $report)
                        <div class="py-2.5 flex items-center justify-between gap-3">
                            <div class="truncate text-slate-800">
                                <span class="font-mono font-medium mr-1">{{ $report->ticket_number }}</span>
                                {{ $report->categoryLabel() }}
                            </div>
                            <span class="px-2 py-0.5 border border-slate-200 bg-slate-50 text-slate-700 uppercase shrink-0">{{ $report->status }}</span>
                        </div>
                    @empty
                        <div class="py-3 text-slate-500">Belum ada laporan layanan.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Jadwal Mendatang dan Pemesanan Terbaru --}}
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        <div class="bg-white border border-slate-200">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-2xl font-normal text-slate-950">Jadwal Keberangkatan Aktif</h2>
                <a href="{{ route('admin.schedules.index') }}" class="text-xs font-medium text-[#0F766E] underline underline-offset-4">Semua jadwal</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wider text-slate-600">
                            <th class="px-4 py-3">Kode</th>
                            <th class="px-4 py-3">Koridor</th>
                            <th class="px-4 py-3">Jam</th>
                            <th class="px-4 py-3">Sisa Kursi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($upcomingSchedules as $schedule)
                            <tr>
                                <td class="px-4 py-3 font-mono text-xs text-slate-700">{{ $schedule->schedule_code }}</td>
                                <td class="px-4 py-3 text-slate-900">{{ $schedule->transitRoute->code }} — {{ $schedule->vehicle->unit_code }}</td>
                                <td class="px-4 py-3 font-mono text-xs text-slate-700">{{ substr($schedule->departure_time, 0, 5) }} ({{ $schedule->departure_date->format('d/m') }})</td>
                                <td class="px-4 py-3 font-mono text-slate-900">{{ $schedule->available_seats }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white border border-slate-200">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-2xl font-normal text-slate-950">Pemesanan Tiket Terbaru</h2>
                <a href="{{ route('admin.bookings.index') }}" class="text-xs font-medium text-[#0F766E] underline underline-offset-4">Semua tiket</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wider text-slate-600">
                            <th class="px-4 py-3">Kode</th>
                            <th class="px-4 py-3">Penumpang</th>
                            <th class="px-4 py-3">Total</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($recentBookings as $booking)
                            <tr>
                                <td class="px-4 py-3 font-mono text-xs text-slate-700">{{ $booking->booking_code }}</td>
                                <td class="px-4 py-3 text-slate-900">{{ $booking->passenger_name }} ({{ $booking->seat_count }} kursi)</td>
                                <td class="px-4 py-3 font-medium text-slate-900">Rp {{ number_format($booking->total_fare, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-xs">{{ $booking->paymentStatusLabel() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
