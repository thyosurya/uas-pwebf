@extends('layouts.admin')

@section('title', 'Pemesanan dan Tiket — TransLoka')
@section('page_title', 'Manajemen Pemesanan dan Tiket')
@section('page_subtitle', 'Konfirmasi pembayaran penumpang, verifikasi check-in kode tiket, dan kelola pembatalan kursi.')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <form action="{{ route('admin.bookings.verify') }}" method="POST" class="lg:col-span-5 bg-white border border-slate-200 p-4 flex gap-2 items-center">
            @csrf
            <input type="text" name="booking_code" placeholder="Verifikasi cepat kode tiket (TLK-...)" required class="flex-1 border border-slate-300 px-3 py-2 font-mono text-xs uppercase text-slate-900">
            <button type="submit" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider bg-[#0F766E] text-white hover:bg-[#0F1B2D] cursor-pointer">
                Check-in
            </button>
        </form>

        <form action="{{ route('admin.bookings.index') }}" method="GET" class="lg:col-span-7 bg-white border border-slate-200 p-4 flex flex-wrap gap-2 items-center">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode tiket, nama, atau nomor HP" class="flex-1 min-w-[180px] border border-slate-300 px-3 py-2 text-xs">
            <select name="payment_status" class="border border-slate-300 bg-white px-3 py-2 text-xs">
                <option value="">Semua status pembayaran</option>
                <option value="pending" @selected(request('payment_status') === 'pending')>Menunggu Pembayaran</option>
                <option value="paid" @selected(request('payment_status') === 'paid')>Lunas</option>
                <option value="cancelled" @selected(request('payment_status') === 'cancelled')>Dibatalkan</option>
            </select>
            <button type="submit" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider bg-[#0F1B2D] text-white cursor-pointer">Saring</button>
            @if(request()->filled('q') || request()->filled('payment_status'))
                <a href="{{ route('admin.bookings.index') }}" class="px-3 py-2 text-xs border border-slate-300 text-slate-700">Reset</a>
            @endif
        </form>
    </div>

    <div class="bg-white border border-slate-200 overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-600">
                    <th class="px-4 py-3.5">Kode Tiket</th>
                    <th class="px-4 py-3.5">Penumpang</th>
                    <th class="px-4 py-3.5">Jadwal dan Titik Naik</th>
                    <th class="px-4 py-3.5">Tarif</th>
                    <th class="px-4 py-3.5">Pembayaran</th>
                    <th class="px-4 py-3.5">Check-in</th>
                    <th class="px-4 py-3.5 text-right">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($bookings as $booking)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-4 font-mono text-xs font-semibold text-slate-900">
                            <a href="{{ route('bookings.show', $booking->booking_code) }}" target="_blank" class="underline underline-offset-4 hover:text-[#0F766E]">
                                {{ $booking->booking_code }}
                            </a>
                        </td>
                        <td class="px-4 py-4">
                            <div class="font-medium text-slate-900">{{ $booking->passenger_name }}</div>
                            <div class="font-mono text-xs text-slate-500">{{ $booking->passenger_phone }}</div>
                        </td>
                        <td class="px-4 py-4">
                            <div class="text-slate-900">{{ $booking->schedule->transitRoute->code }} — {{ $booking->schedule->departure_date->format('d/m') }} ({{ substr($booking->schedule->departure_time, 0, 5) }})</div>
                            <div class="text-xs text-slate-500">Naik: {{ $booking->boarding_stop }} ({{ $booking->seat_count }} kursi)</div>
                        </td>
                        <td class="px-4 py-4 font-medium whitespace-nowrap">Rp {{ number_format($booking->total_fare, 0, ',', '.') }}</td>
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
                        <td colspan="7" class="px-4 py-10 text-center text-slate-600">Tidak ada pemesanan yang cocok dengan pencarian.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
