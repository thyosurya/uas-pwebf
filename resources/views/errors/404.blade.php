@extends('layouts.public')

@section('title', 'Halaman Tidak Ditemukan — TransLoka')

@section('content')
    <section class="py-24 px-6 sm:px-10 bg-[#F4F6F9] min-h-[70vh] flex items-center">
        <div class="max-w-2xl mx-auto w-full bg-white border border-slate-200 p-10">
            <div class="font-mono text-xs font-semibold text-[#0F766E] uppercase tracking-widest">Kode Status 404</div>
            <h1 class="text-4xl font-normal text-slate-950 mt-2">Data atau Halaman Tidak Ditemukan</h1>
            <p class="text-sm text-slate-600 mt-3 leading-relaxed">
                Tautan yang Anda tuju tidak tersedia atau data perjalanan dengan kode tersebut tidak tercatat dalam basis data TransLoka.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('home') }}" class="px-6 py-2.5 text-sm font-medium bg-[#0F1B2D] text-white hover:bg-[#0F766E] transition-colors">
                    Kembali ke Beranda
                </a>
                <a href="{{ route('bookings.lookup') }}" class="px-6 py-2.5 text-sm font-medium border border-slate-300 text-slate-900 hover:bg-slate-100 transition-colors">
                    Periksa Kode Tiket
                </a>
            </div>
        </div>
    </section>
@endsection
