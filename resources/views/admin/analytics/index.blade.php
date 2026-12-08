@extends('layouts.admin')

@section('title', 'Rekap Operasional dan Ekspor — TransLoka')
@section('page_title', 'Rekap Operasional dan Ekspor Data')
@section('page_subtitle', 'Ringkasan transaksi, pendapatan per koridor, dan ekspor laporan CSV untuk kebutuhan administrasi.')

@section('header_actions')
    <div class="no-print flex items-center gap-2">
        <a href="{{ route('admin.analytics.export-csv', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold uppercase tracking-wider bg-[#0F766E] text-white hover:bg-[#0F1B2D] transition-colors">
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
    <form action="{{ route('admin.analytics.index') }}" method="GET" class="no-print bg-white border border-slate-200 p-4 flex flex-wrap gap-4 items-end">
        <div>
            <label for="start_date" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Tanggal Mulai</label>
            <input id="start_date" type="date" name="start_date" value="{{ $startDate }}" class="border border-slate-300 px-3 py-2 text-xs">
        </div>
        <div>
            <label for="end_date" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Tanggal Akhir</label>
            <input id="end_date" type="date" name="end_date" value="{{ $endDate }}" class="border border-slate-300 px-3 py-2 text-xs">
        </div>
        <button type="submit" class="px-5 py-2 text-xs font-semibold uppercase tracking-wider bg-[#0F1B2D] text-white cursor-pointer">
            Tampilkan Periode
        </button>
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
        <div class="xl:col-span-8 bg-white border border-slate-200 overflow-x-auto">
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
                    @foreach($routeRecap as $row)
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
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="xl:col-span-4 bg-white border border-slate-200 overflow-x-auto">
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
                    @foreach($categoryRecap as $cat)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $cat['category'] }}</td>
                            <td class="px-4 py-3 font-mono text-xs">{{ $cat['sold_seats'] }}</td>
                            <td class="px-4 py-3 text-right font-medium text-slate-900">Rp {{ number_format($cat['paid_revenue'], 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
