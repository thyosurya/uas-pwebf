@extends('layouts.public')

@section('title', 'Pemesanan Tiket — TransLoka')

@section('content')
    <section class="py-14 px-6 sm:px-10 bg-[#F4F6F9] border-b border-slate-200">
        <div class="max-w-5xl mx-auto">
            <a href="{{ route('schedules.public') }}" class="text-xs uppercase tracking-wider text-slate-600 hover:text-slate-950 underline underline-offset-4">
                Kembali ke daftar jadwal
            </a>
            <h1 class="text-4xl font-normal text-slate-950 mt-4">Pemesanan Tiket Perjalanan</h1>
            <p class="text-sm text-slate-600 mt-1">
                Lengkapi identitas penumpang dan titik naik untuk menerbitkan kode tiket dan bukti QR keberangkatan.
            </p>
        </div>
    </section>

    <section class="py-12 px-6 sm:px-10 bg-white">
        <div class="max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-5 border border-slate-200 bg-[#F4F6F9] p-6 space-y-5">
                <div>
                    <div class="font-mono text-xs text-slate-500">{{ $schedule->schedule_code }}</div>
                    <h2 class="text-2xl font-medium text-slate-950 mt-1">{{ $schedule->transitRoute->name }}</h2>
                    <div class="text-sm text-slate-600 mt-1">
                        {{ $schedule->transitRoute->originTerminal->name }} ke {{ $schedule->transitRoute->destinationTerminal->name }}
                    </div>
                </div>

                <div class="border-t border-slate-300 pt-4 space-y-2.5 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-600">Tanggal</span>
                        <span class="font-medium text-slate-900">{{ $schedule->departure_date->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-600">Waktu Berangkat</span>
                        <span class="font-mono font-medium text-slate-900">{{ substr($schedule->departure_time, 0, 5) }} – {{ substr($schedule->arrival_time, 0, 5) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-600">Armada</span>
                        <span class="font-medium text-slate-900">{{ $schedule->vehicle->category }} ({{ $schedule->vehicle->unit_code }})</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-600">Nomor Polisi</span>
                        <span class="font-mono text-slate-900">{{ $schedule->vehicle->plate_number }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-600">Pengemudi</span>
                        <span class="font-medium text-slate-900">{{ $schedule->driver->name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-600">Sisa Kursi</span>
                        <span class="font-mono font-semibold text-[#0F766E]">{{ $schedule->available_seats }} kursi</span>
                    </div>
                    <div class="flex justify-between pt-2 border-t border-slate-300">
                        <span class="text-slate-600">Tarif per Kursi</span>
                        <span class="font-semibold text-slate-950">{{ $schedule->transitRoute->formattedFare() }}</span>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 border border-slate-200 p-6 sm:p-8">
                @if($errors->any())
                    <div class="mb-6 border border-rose-200 bg-rose-50 text-rose-900 px-4 py-3 text-sm">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('bookings.store', $schedule) }}" method="POST" class="space-y-5">
                    @csrf
                    <input type="hidden" id="fare_per_seat" value="{{ $schedule->transitRoute->fare }}">

                    <div>
                        <label for="passenger_name" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Nama Lengkap Penumpang</label>
                        <input id="passenger_name" type="text" name="passenger_name" value="{{ old('passenger_name', auth()->user()?->name) }}" required class="w-full border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-[#0F766E]">
                    </div>

                    <div>
                        <label for="passenger_phone" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Nomor Telepon atau WhatsApp</label>
                        <input id="passenger_phone" type="text" name="passenger_phone" value="{{ old('passenger_phone', auth()->user()?->phone) }}" placeholder="08xxxxxxxxxx" required class="w-full border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-[#0F766E]">
                    </div>

                    <div>
                        <label for="boarding_stop" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Titik Naik Penumpang</label>
                        @php
                            $stops = $schedule->transitRoute->stops ?: [$schedule->transitRoute->originTerminal->name];
                        @endphp
                        <select id="boarding_stop" name="boarding_stop" required class="w-full border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-[#0F766E]">
                            @foreach($stops as $stop)
                                <option value="{{ $stop }}" @selected(old('boarding_stop') === $stop)>{{ $stop }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="seat_count_input" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Jumlah Kursi</label>
                        <input id="seat_count_input" type="number" name="seat_count" min="1" max="{{ min(6, $schedule->available_seats) }}" value="{{ old('seat_count', 1) }}" required class="w-full border border-slate-300 px-3.5 py-2.5 text-sm font-mono text-slate-900 focus:outline-none focus:border-[#0F766E]">
                    </div>

                    <div>
                        <label for="payment_method" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Metode Pembayaran</label>
                        <select id="payment_method" name="payment_method" required class="w-full border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-[#0F766E]">
                            <option value="qris" @selected(old('payment_method', 'qris') === 'qris')>QRIS Loket Digital</option>
                            <option value="transfer" @selected(old('payment_method') === 'transfer')>Transfer Bank Lokal</option>
                            <option value="tunai" @selected(old('payment_method') === 'tunai')>Tunai di Terminal</option>
                        </select>
                        <p class="text-xs text-slate-500 mt-1.5">Pembayaran digital dapat langsung dikonfirmasi setelah e-tiket diterbitkan.</p>
                    </div>

                    <div class="border-t border-b border-slate-200 py-4 flex items-center justify-between">
                        <span class="text-sm text-slate-600">Total Tarif Pembayaran</span>
                        <span id="total_fare_preview" class="font-serif text-3xl font-medium text-slate-950">{{ $schedule->transitRoute->formattedFare() }}</span>
                    </div>

                    @if($schedule->status === 'scheduled' && $schedule->available_seats > 0)
                        <button type="submit" class="w-full py-3 text-sm font-medium bg-[#0F1B2D] text-white hover:bg-[#0F766E] transition-colors cursor-pointer">
                            Konfirmasi dan Terbitkan Tiket
                        </button>
                    @else
                        <div class="p-3 bg-slate-100 text-slate-600 text-sm text-center">
                            Jadwal keberangkatan ini tidak tersedia untuk pemesanan baru.
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </section>
@endsection
