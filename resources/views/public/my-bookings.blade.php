@extends('layouts.public')

@section('title', 'Tiket Saya — TransLoka')

@section('content')
    <section class="bg-[#F4F6F9] border-b border-slate-200 py-14 px-6 sm:px-10">
        <div class="max-w-6xl mx-auto flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <h1 class="text-4xl font-normal text-slate-950">Riwayat Pemesanan Tiket</h1>
                <p class="text-sm text-slate-600 mt-1">Daftar tiket perjalanan yang dipesan melalui akun {{ auth()->user()->name }}.</p>
            </div>
            <a href="{{ route('schedules.public') }}" class="px-5 py-2.5 text-sm font-medium bg-[#0F1B2D] text-white hover:bg-[#0F766E] transition-colors">
                Pesan Perjalanan Baru
            </a>
        </div>
    </section>

    <section class="py-12 px-6 sm:px-10 bg-white">
        <div class="max-w-6xl mx-auto border border-slate-200 overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-600">
                        <th class="px-4 py-3.5">Kode Tiket</th>
                        <th class="px-4 py-3.5">Koridor</th>
                        <th class="px-4 py-3.5">Jadwal</th>
                        <th class="px-4 py-3.5">Kursi dan Total</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    @forelse($bookings as $booking)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-4 font-mono text-xs font-medium text-slate-900">{{ $booking->booking_code }}</td>
                            <td class="px-4 py-4">
                                <div class="font-medium text-slate-900">{{ $booking->schedule->transitRoute->name }}</div>
                                <div class="text-xs text-slate-600">Titik naik: {{ $booking->boarding_stop }}</div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap font-mono text-xs text-slate-700">
                                {{ $booking->schedule->departure_date->format('d M Y') }} ({{ substr($booking->schedule->departure_time, 0, 5) }})
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                {{ $booking->seat_count }} kursi — Rp {{ number_format($booking->total_fare, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 text-xs border {{ $booking->payment_status === 'paid' ? 'border-teal-200 bg-teal-50 text-teal-800' : ($booking->payment_status === 'cancelled' ? 'border-rose-200 bg-rose-50 text-rose-800' : 'border-amber-200 bg-amber-50 text-amber-800') }}">
                                    {{ $booking->paymentStatusLabel() }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-right">
                                <a href="{{ route('bookings.show', $booking->booking_code) }}" class="text-xs font-medium text-[#0F766E] underline underline-offset-4">
                                    Buka E-Tiket
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-slate-600">Anda belum memiliki riwayat pemesanan tiket.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
