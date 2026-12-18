@extends('layouts.admin')

@section('title', 'Rekap Operasional dan Ekspor — TransLoka')
@section('page_title', 'Rekap Operasional dan Ekspor Data')
@section('page_subtitle', 'Ringkasan transaksi, pendapatan per koridor, metode pembayaran, dan ekspor laporan CSV.')

@section('header_actions')
    <div class="no-print flex items-center gap-2">
        <a href="{{ route('admin.analytics.export-csv', ['start_date' => $startDate, 'end_date' => $endDate, 'transit_route_id' => $selectedRouteId, 'category' => $selectedCategory]) }}" class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold uppercase tracking-wider bg-[#0F766E] text-white hover:bg-[#0F1B2D] transition-colors">
            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                <polyline points="7 10 12 15 17 10" />
                <line x1="12" y1="15" x2="12" y2="3" />
            </svg>
            <span>Unduh CSV</span>
        </a>
        <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold uppercase tracking-wider border border-slate-300 bg-white text-slate-900 hover:bg-slate-100 cursor-pointer">
            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="6 9 6 2 18 2 18 9" />
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                <rect x="6" y="14" width="12" height="8" />
            </svg>
            <span>Cetak Rekap</span>
        </button>
    </div>
@endsection

@section('content')
    <form action="{{ route('admin.analytics.index') }}" method="GET" class="no-print bg-white border border-slate-200 p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
        <div class="lg:col-span-2">
            <label for="start_date" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Tanggal Mulai</label>
            <input id="start_date" type="date" name="start_date" value="{{ $startDate }}" class="w-full border border-slate-300 px-3 py-2 text-xs">
        </div>
        <div class="lg:col-span-2">
            <label for="end_date" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Tanggal Akhir</label>
            <input id="end_date" type="date" name="end_date" value="{{ $endDate }}" class="w-full border border-slate-300 px-3 py-2 text-xs">
        </div>
        <div class="lg:col-span-3">
            <label for="an_route" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Koridor</label>
            <select id="an_route" name="transit_route_id" class="w-full border border-slate-300 bg-white px-3 py-2 text-xs">
                <option value="">Semua koridor</option>
                @foreach($allRoutes as $r)
                    <option value="{{ $r->id }}" @selected((string) $selectedRouteId === (string) $r->id)>{{ $r->code }} — {{ $r->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-2">
            <label for="an_cat" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Kategori Armada</label>
            <select id="an_cat" name="category" class="w-full border border-slate-300 bg-white px-3 py-2 text-xs">
                <option value="">Semua kategori</option>
                @foreach(['Angkot', 'Bentor Listrik', 'Mikrobus', 'Shuttle'] as $cat)
                    <option value="{{ $cat }}" @selected($selectedCategory === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-3 flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2 text-xs font-semibold uppercase tracking-wider bg-[#0F1B2D] text-white hover:bg-[#0F766E] cursor-pointer">
                Tampilkan Rekap
            </button>
            @if(request()->hasAny(['start_date', 'end_date', 'transit_route_id', 'category']))
                <a href="{{ route('admin.analytics.index') }}" class="px-3 py-2 text-xs border border-slate-300 text-slate-700 hover:bg-slate-100">Reset</a>
            @endif
        </div>
    </form>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 border-t border-l border-slate-300 bg-white">
        <div class="p-6 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pendapatan Lunas Periode</div>
            <div class="font-serif text-3xl font-medium text-slate-950 mt-2">Rp {{ number_format($summary['paid_revenue'], 0, ',', '.') }}</div>
            <div class="text-xs text-slate-600 mt-1">{{ $summary['paid_transactions'] }} transaksi terbayar</div>
        </div>
        <div class="p-6 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Kursi Terjual</div>
            <div class="font-serif text-3xl font-medium text-slate-950 mt-2">{{ $summary['sold_seats'] }}</div>
            <div class="text-xs text-slate-600 mt-1">Tidak termasuk tiket dibatalkan</div>
        </div>
        <div class="p-6 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Realisasi Jadwal</div>
            <div class="font-serif text-3xl font-medium text-slate-950 mt-2">{{ $summary['arrived_schedules'] }} dari {{ $summary['total_schedules'] }}</div>
            <div class="text-xs text-slate-600 mt-1">Jadwal berstatus tiba di tujuan</div>
        </div>
        <div class="p-6 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Laporan Selesai</div>
            <div class="font-serif text-3xl font-medium text-slate-950 mt-2">{{ $summary['resolved_reports'] }}</div>
            <div class="text-xs text-slate-600 mt-1">Keluhan dan masukan dituntaskan</div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
        <div class="xl:col-span-7 bg-white border border-slate-200 overflow-x-auto">
            <div class="px-6 py-4 border-b border-slate-200">
                <h2 class="text-2xl font-normal text-slate-950">Rekap Pendapatan per Koridor</h2>
            </div>
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-600">
                        <th class="px-4 py-3">Kode</th>
                        <th class="px-4 py-3">Koridor</th>
                        <th class="px-4 py-3">Jadwal</th>
                        <th class="px-4 py-3">Kursi</th>
                        <th class="px-4 py-3 text-right">Pendapatan Lunas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($routeRecap as $row)
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs text-slate-800">{{ $row['code'] }}</td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-slate-900">{{ $row['name'] }}</div>
                                <div class="text-xs text-slate-500">{{ $row['category'] }}</div>
                            </td>
                            <td class="px-4 py-3 font-mono text-xs">{{ $row['schedule_count'] }}</td>
                            <td class="px-4 py-3 font-mono text-xs">{{ $row['sold_seats'] }}</td>
                            <td class="px-4 py-3 text-right font-medium text-slate-900">Rp {{ number_format($row['paid_revenue'], 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-600">Tidak ada data koridor untuk filter yang dipilih.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="xl:col-span-5 space-y-6">
            <div class="bg-white border border-slate-200 overflow-x-auto">
                <div class="px-6 py-4 border-b border-slate-200">
                    <h2 class="text-2xl font-normal text-slate-950">Rekap per Metode Pembayaran</h2>
                </div>
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-600">
                            <th class="px-4 py-3">Metode</th>
                            <th class="px-4 py-3">Transaksi</th>
                            <th class="px-4 py-3 text-right">Total Lunas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($paymentMethodRecap as $pm)
                            <tr>
                                <td class="px-4 py-3 font-medium text-slate-900">{{ $pm['label'] }}</td>
                                <td class="px-4 py-3 font-mono text-xs">{{ $pm['count'] }}</td>
                                <td class="px-4 py-3 text-right font-medium text-slate-900">Rp {{ number_format($pm['paid_revenue'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="bg-white border border-slate-200 overflow-x-auto">
                <div class="px-6 py-4 border-b border-slate-200">
                    <h2 class="text-2xl font-normal text-slate-950">Rekap per Kategori Armada</h2>
                </div>
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-600">
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Kursi</th>
                            <th class="px-4 py-3 text-right">Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($categoryRecap as $cat)
                            <tr>
                                <td class="px-4 py-3 font-medium text-slate-900">{{ $cat['category'] }}</td>
                                <td class="px-4 py-3 font-mono text-xs">{{ $cat['sold_seats'] }}</td>
                                <td class="px-4 py-3 text-right font-medium text-slate-900">Rp {{ number_format($cat['paid_revenue'], 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-6 text-center text-slate-600">Tidak ada data kategori.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
