@extends('layouts.public')

@section('title', 'Cek Tiket Perjalanan — TransLoka')

@section('content')
    <section class="py-20 px-6 sm:px-10 bg-[#F4F6F9] min-h-[70vh] flex items-center">
        <div class="max-w-xl mx-auto w-full bg-white border border-slate-200 p-8 sm:p-10">
            <h1 class="text-4xl font-normal text-slate-950">Periksa Tiket Elektronik</h1>
            <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                Masukkan kode pemesanan yang tertera pada bukti transaksi untuk menampilkan detail perjalanan, status pembayaran, serta kode QR check-in.
            </p>

            @if($errors->any())
                <div class="mt-5 border border-rose-200 bg-rose-50 text-rose-900 px-4 py-3 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('bookings.lookup') }}" method="GET" class="mt-6 space-y-4">
                <div>
                    <label for="booking_code" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Kode Pemesanan</label>
                    <input id="booking_code" type="text" name="booking_code" value="{{ old('booking_code') }}" placeholder="Contoh: TLK-261205-1002" required class="w-full border border-slate-300 px-4 py-3 font-mono text-sm uppercase text-slate-900 focus:outline-none focus:border-[#0F766E]">
                </div>
                <button type="submit" class="w-full py-3 text-sm font-medium bg-[#0F1B2D] text-white hover:bg-[#0F766E] transition-colors cursor-pointer">
                    Tampilkan Tiket
                </button>
            </form>
        </div>
    </section>
@endsection
