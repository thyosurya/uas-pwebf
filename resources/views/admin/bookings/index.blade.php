@extends('layouts.admin')

@section('title', 'Pemesanan dan Tiket — TransLoka')
@section('page_title', 'Manajemen Pemesanan dan Tiket')
@section('page_subtitle', 'Konfirmasi pembayaran penumpang, aksi massal loket, verifikasi check-in kode tiket, dan ekspor CSV tersaring.')

@section('header_actions')
    <a href="{{ route('admin.bookings.export-csv', request()->query()) }}" class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold uppercase tracking-wider bg-[#0F766E] text-white hover:bg-[#0F1B2D] transition-colors">
        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
            <polyline points="7 10 12 15 17 10" />
            <line x1="12" y1="15" x2="12" y2="3" />
        </svg>
        <span>Ekspor CSV Tersaring</span>
    </a>
@endsection

@section('content')
    <div class="grid grid-cols-2 lg:grid-cols-4 border-t border-l border-slate-300 bg-white">
        <div class="p-4 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Transaksi Tersaring</div>
            <div class="font-serif text-2xl font-medium text-slate-950 mt-1">{{ $filteredSummary['count'] }}</div>
        </div>
        <div class="p-4 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Kursi Aktif</div>
            <div class="font-serif text-2xl font-medium text-slate-950 mt-1">{{ $filteredSummary['seats'] }} kursi</div>
        </div>
        <div class="p-4 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Lunas Tersaring</div>
            <div class="font-serif text-2xl font-medium text-[#0F766E] mt-1">Rp {{ number_format($filteredSummary['paid_total'], 0, ',', '.') }}</div>
        </div>
        <div class="p-4 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Menunggu Pembayaran</div>
            <div class="font-serif text-2xl font-medium text-amber-700 mt-1">{{ $filteredSummary['pending_count'] }}</div>
        </div>
    </div>

    {{-- Verifikasi Cepat + Aksi Massal (HTML5 form attribute prevents nested forms) --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <form action="{{ route('admin.bookings.verify') }}" method="POST" class="lg:col-span-5 bg-white border border-slate-200 p-4 flex gap-2 items-center">
            @csrf
            <input type="text" name="booking_code" placeholder="Verifikasi cepat kode tiket (TLK-...)" required class="flex-1 border border-slate-300 px-3 py-2 font-mono text-xs uppercase text-slate-900">
            <button type="submit" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider bg-[#0F766E] text-white hover:bg-[#0F1B2D] cursor-pointer">
                Check-in
            </button>
        </form>

        <form id="bulk-bookings-form" action="{{ route('admin.bookings.bulk') }}" method="POST" class="lg:col-span-7 bg-white border border-slate-200 p-4 flex flex-wrap items-center justify-between gap-3">
            @csrf
            <div class="text-xs text-slate-600">
                Aksi massal untuk <span id="bulk-selected-count" class="font-mono font-semibold text-slate-900">0</span> tiket terpilih:
            </div>
            <div class="flex items-center gap-2">
                <select name="action" required class="border border-slate-300 bg-white px-3 py-2 text-xs">
                    <option value="mark_paid">Tandai Lunas Sekaligus</option>
                    <option value="checkin">Lunasi &amp; Check-in Sekaligus</option>
                </select>
                <button type="submit" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider bg-[#0F1B2D] text-white hover:bg-[#0F766E] cursor-pointer">
                    Jalankan
                </button>
            </div>
        </form>
    </div>

    {{-- Multi-Filter Bar --}}
    <form action="{{ route('admin.bookings.index') }}" method="GET" class="bg-white border border-slate-200 p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
        <div class="lg:col-span-3">
            <label for="bk_q" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Kode, Referensi, Nama, atau HP</label>
            <input id="bk_q" type="text" name="q" value="{{ request('q') }}" placeholder="TLK-..., PAY-..., nama" class="w-full border border-slate-300 px-3 py-2 text-xs">
        </div>
        <div class="lg:col-span-2">
            <label for="bk_route" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Koridor</label>
            <select id="bk_route" name="transit_route_id" class="w-full border border-slate-300 bg-white px-2.5 py-2 text-xs">
                <option value="">Semua koridor</option>
                @foreach($routes as $route)
                    <option value="{{ $route->id }}" @selected((string) request('transit_route_id') === (string) $route->id)>{{ $route->code }} — {{ $route->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-2">
            <label for="bk_pay" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Pembayaran</label>
            <select id="bk_pay" name="payment_status" class="w-full border border-slate-300 bg-white px-2.5 py-2 text-xs">
                <option value="">Semua status</option>
                <option value="pending" @selected(request('payment_status') === 'pending')>Menunggu</option>
                <option value="paid" @selected(request('payment_status') === 'paid')>Lunas</option>
                <option value="cancelled" @selected(request('payment_status') === 'cancelled')>Dibatalkan</option>
            </select>
        </div>
        <div class="lg:col-span-1">
            <label for="bk_method" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Metode</label>
            <select id="bk_method" name="payment_method" class="w-full border border-slate-300 bg-white px-2 py-2 text-xs">
                <option value="">Semua</option>
                <option value="qris" @selected(request('payment_method') === 'qris')>QRIS</option>
                <option value="transfer" @selected(request('payment_method') === 'transfer')>Transfer</option>
                <option value="tunai" @selected(request('payment_method') === 'tunai')>Tunai</option>
            </select>
        </div>
        <div class="lg:col-span-2">
            <label for="bk_checkin" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Check-in &amp; Tanggal</label>
            <div class="grid grid-cols-2 gap-1.5">
                <select id="bk_checkin" name="checkin_status" class="border border-slate-300 bg-white px-2 py-2 text-xs">
                    <option value="">Semua</option>
                    <option value="not_checked_in" @selected(request('checkin_status') === 'not_checked_in')>Belum</option>
                    <option value="checked_in" @selected(request('checkin_status') === 'checked_in')>Sudah</option>
                </select>
                <input type="date" name="date" value="{{ request('date') }}" aria-label="Tanggal berangkat" class="border border-slate-300 px-2 py-2 text-xs">
            </div>
        </div>
        <div class="lg:col-span-2 flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2 text-xs font-semibold uppercase tracking-wider bg-[#0F1B2D] text-white hover:bg-[#0F766E] cursor-pointer">Saring</button>
            @if(request()->hasAny(['q', 'transit_route_id', 'payment_status', 'payment_method', 'checkin_status', 'date', 'sort']))
                <a href="{{ route('admin.bookings.index') }}" class="px-3 py-2 text-xs border border-slate-300 text-slate-700 hover:bg-slate-100">Reset</a>
            @endif
        </div>
    </form>

    <div class="bg-white border border-slate-200 overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-600">
                    <th class="px-3 py-3.5 w-10 text-center">
                        <input id="bulk-select-all" type="checkbox" aria-label="Pilih semua tiket di halaman ini" class="cursor-pointer">
                    </th>
                    <th class="px-4 py-3.5">Kode Tiket</th>
                    <th class="px-4 py-3.5">Penumpang</th>
                    <th class="px-4 py-3.5">Jadwal dan Titik Naik</th>
                    <th class="px-4 py-3.5">Metode &amp; Tarif</th>
                    <th class="px-4 py-3.5">Pembayaran</th>
                    <th class="px-4 py-3.5">Check-in</th>
                    <th class="px-4 py-3.5 text-right">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($bookings as $booking)
                    <tr class="hover:bg-slate-50">
                        <td class="px-3 py-4 text-center">
                            @if($booking->payment_status !== 'cancelled' && $booking->checkin_status !== 'checked_in')
                                <input type="checkbox" name="booking_ids[]" value="{{ $booking->id }}" form="bulk-bookings-form" class="bulk-item-checkbox cursor-pointer">
                            @endif
                        </td>
                        <td class="px-4 py-4 font-mono text-xs font-semibold text-slate-900 whitespace-nowrap">
                            <a href="{{ route('bookings.show', $booking->booking_code) }}" target="_blank" class="underline underline-offset-4 hover:text-[#0F766E]">
                                {{ $booking->booking_code }}
                            </a>
                            @if($booking->payment_reference)
                                <div class="text-[11px] font-normal text-slate-500 mt-0.5">{{ $booking->payment_reference }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-4">
                            <div class="font-medium text-slate-900">{{ $booking->passenger_name }}</div>
                            <div class="font-mono text-xs text-slate-500">{{ $booking->passenger_phone }}</div>
                        </td>
                        <td class="px-4 py-4">
                            <div class="text-slate-900">{{ $booking->schedule->transitRoute->code }} — {{ $booking->schedule->departure_date->format('d/m') }} ({{ substr($booking->schedule->departure_time, 0, 5) }})</div>
                            <div class="text-xs text-slate-500">Naik: {{ $booking->boarding_stop }} ({{ $booking->seat_count }} kursi)</div>
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <div class="font-medium text-slate-900">Rp {{ number_format($booking->total_fare, 0, ',', '.') }}</div>
                            <div class="text-xs text-slate-500">{{ $booking->paymentMethodLabel() }}</div>
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 text-xs border {{ $booking->payment_status === 'paid' ? 'border-teal-200 bg-teal-50 text-teal-800' : ($booking->payment_status === 'cancelled' ? 'border-rose-200 bg-rose-50 text-rose-800' : 'border-amber-200 bg-amber-50 text-amber-800') }}">
                                {{ $booking->paymentStatusLabel() }}
                            </span>
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap text-xs text-slate-700">
                            {{ $booking->checkinStatusLabel() }}
                        </td>
                        <td class="px-4 py-4 text-right whitespace-nowrap space-x-2">
                            @if($booking->payment_status === 'pending')
                                <form action="{{ route('admin.bookings.paid', $booking) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-2.5 py-1 text-xs bg-[#0F766E] text-white cursor-pointer">Tandai Lunas</button>
                                </form>
                            @endif

                            @if($booking->payment_status === 'paid' && $booking->checkin_status === 'not_checked_in')
                                <form action="{{ route('admin.bookings.checkin', $booking) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-2.5 py-1 text-xs bg-[#0F1B2D] text-white cursor-pointer">Check-in</button>
                                </form>
                            @endif

                            @if($booking->payment_status !== 'cancelled' && $booking->checkin_status !== 'checked_in')
                                <form action="{{ route('admin.bookings.cancel', $booking) }}" method="POST" class="inline" onsubmit="return confirm('Batalkan tiket dan kembalikan kursi?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-xs font-medium text-rose-700 underline underline-offset-4 cursor-pointer">Batalkan</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-10 text-center text-slate-600">Tidak ada pemesanan yang cocok dengan filter pencarian.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($bookings->hasPages())
        <div class="bg-white border border-slate-200 px-4 py-3">
            {{ $bookings->links() }}
        </div>
    @endif
@endsection
