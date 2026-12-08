@extends('layouts.public')

@section('title', 'Tiket Elektronik ' . $booking->booking_code . ' — TransLoka')

@section('content')
    <section class="py-12 px-6 sm:px-10 bg-[#F4F6F9] min-h-[70vh]">
        <div class="max-w-3xl mx-auto">
            <div class="no-print flex flex-wrap items-center justify-between gap-4 mb-6">
                <a href="{{ route('schedules.public') }}" class="text-xs uppercase tracking-wider text-slate-600 hover:text-slate-950 underline underline-offset-4">
                    Cari jadwal lainnya
                </a>
                <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold uppercase tracking-wider border border-slate-300 bg-white text-slate-900 hover:bg-slate-100 cursor-pointer">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="6 9 6 2 18 2 18 9" />
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                        <rect x="6" y="14" width="12" height="8" />
                    </svg>
                    <span>Cetak Tiket</span>
                </button>
            </div>

            <div class="bg-white border border-slate-300">
                <div class="bg-[#0F1B2D] text-white px-8 py-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div class="text-xs uppercase tracking-[0.14em] text-teal-300">Tiket Elektronik TransLoka</div>
                        <h1 class="text-3xl font-normal text-white mt-1 font-mono">{{ $booking->booking_code }}</h1>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1 text-xs font-medium border {{ $booking->payment_status === 'paid' ? 'border-teal-400 text-teal-200' : ($booking->payment_status === 'cancelled' ? 'border-rose-400 text-rose-200' : 'border-amber-400 text-amber-200') }}">
                            {{ $booking->paymentStatusLabel() }}
                        </span>
                        <span class="px-3 py-1 text-xs font-medium border border-slate-600 text-slate-200">
                            {{ $booking->checkinStatusLabel() }}
                        </span>
                    </div>
                </div>

                <div class="p-8 grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
                    <div class="md:col-span-8 space-y-4">
                        <div>
                            <div class="text-xs uppercase tracking-wider text-slate-500">Koridor Perjalanan</div>
                            <div class="text-lg font-medium text-slate-950 mt-0.5">
                                {{ $booking->schedule->transitRoute->code }} — {{ $booking->schedule->transitRoute->name }}
                            </div>
                            <div class="text-sm text-slate-600">
                                {{ $booking->schedule->transitRoute->originTerminal->name }} ke {{ $booking->schedule->transitRoute->destinationTerminal->name }}
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4 pt-4 border-t border-slate-200 text-sm">
                            <div>
                                <div class="text-xs text-slate-500">Nama Penumpang</div>
                                <div class="font-medium text-slate-900">{{ $booking->passenger_name }}</div>
                            </div>
                            <div>
                                <div class="text-xs text-slate-500">Nomor Telepon</div>
                                <div class="font-mono text-slate-900">{{ $booking->passenger_phone }}</div>
                            </div>
                            <div>
                                <div class="text-xs text-slate-500">Tanggal dan Jam</div>
                                <div class="font-mono text-slate-900">{{ $booking->schedule->departure_date->format('d M Y') }}, {{ substr($booking->schedule->departure_time, 0, 5) }}</div>
                            </div>
                            <div>
                                <div class="text-xs text-slate-500">Titik Naik</div>
                                <div class="font-medium text-slate-900">{{ $booking->boarding_stop }}</div>
                            </div>
                            <div>
                                <div class="text-xs text-slate-500">Armada dan Nomor Polisi</div>
                                <div class="text-slate-900">{{ $booking->schedule->vehicle->unit_code }} ({{ $booking->schedule->vehicle->plate_number }})</div>
                            </div>
                            <div>
                                <div class="text-xs text-slate-500">Jumlah Kursi dan Tarif</div>
                                <div class="font-semibold text-slate-950">{{ $booking->seat_count }} kursi — Rp {{ number_format($booking->total_fare, 0, ',', '.') }}</div>
                            </div>
                            <div>
                                <div class="text-xs text-slate-500">Metode Pembayaran</div>
                                <div class="text-slate-900">{{ $booking->paymentMethodLabel() }}</div>
                            </div>
                            <div>
                                <div class="text-xs text-slate-500">Referensi Pembayaran</div>
                                <div class="font-mono text-slate-900">{{ $booking->payment_reference ?? '-' }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="md:col-span-4 flex flex-col items-center justify-center border-t md:border-t-0 md:border-l border-slate-200 pt-6 md:pt-0 md:pl-6">
                        <div data-qr-value="{{ $booking->booking_code }}" class="border border-slate-200 p-2 bg-white"></div>
                        <div class="font-mono text-xs text-slate-600 mt-3 text-center">Pindai atau tunjukkan kode {{ $booking->booking_code }} kepada petugas</div>
                    </div>
                </div>

                @if($booking->payment_status === 'pending' && $booking->payment_method !== 'tunai')
                    <div class="no-print px-8 py-5 bg-teal-50/60 border-t border-slate-200">
                        <form action="{{ route('bookings.confirm-payment', $booking->booking_code) }}" method="POST" class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            @csrf
                            <div class="text-xs text-slate-700 space-y-1">
                                <div class="font-semibold uppercase tracking-wider text-[#0F766E]">Konfirmasi Pembayaran {{ $booking->paymentMethodLabel() }}</div>
                                <div>Masukkan nomor telepon pemesan untuk menyelesaikan pembayaran referensi <span class="font-mono">{{ $booking->payment_reference }}</span>.</div>
                            </div>
                            <div class="flex gap-2">
                                <input type="text" name="passenger_phone" placeholder="Nomor telepon pemesan" required class="border border-slate-300 bg-white px-3 py-1.5 text-xs text-slate-900">
                                <button type="submit" class="px-4 py-1.5 text-xs font-medium bg-[#0F766E] text-white hover:bg-[#0F1B2D] transition-colors cursor-pointer">
                                    Konfirmasi Bayar
                                </button>
                            </div>
                        </form>
                        @error('payment_phone')
                            <p class="text-xs text-rose-700 mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                @endif

                @if($booking->payment_status !== 'cancelled' && $booking->checkin_status !== 'checked_in')
                    <div class="no-print px-8 py-5 bg-slate-50 border-t border-slate-200">
                        <form action="{{ route('bookings.cancel-passenger', $booking->booking_code) }}" method="POST" class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            @csrf
                            <div class="text-xs text-slate-600">
                                Perlu membatalkan perjalanan? Masukkan nomor telepon pemesan untuk mengembalikan kursi ke jadwal.
                            </div>
                            <div class="flex gap-2">
                                <input type="text" name="passenger_phone" placeholder="Nomor telepon pemesan" required class="border border-slate-300 bg-white px-3 py-1.5 text-xs text-slate-900">
                                <button type="submit" class="px-4 py-1.5 text-xs font-medium border border-rose-300 text-rose-700 hover:bg-rose-50 cursor-pointer">
                                    Batalkan Tiket
                                </button>
                            </div>
                        </form>
                        @error('passenger_phone')
                            <p class="text-xs text-rose-700 mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
