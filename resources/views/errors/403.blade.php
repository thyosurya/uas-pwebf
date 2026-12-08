@extends('layouts.public')

@section('title', 'Akses Dibatasi — TransLoka')

@section('content')
    <section class="py-24 px-6 sm:px-10 bg-[#F4F6F9] min-h-[70vh] flex items-center">
        <div class="max-w-2xl mx-auto w-full bg-white border border-slate-200 p-10">
            <div class="font-mono text-xs font-semibold text-[#B45309] uppercase tracking-widest">Kode Status 403</div>
            <h1 class="text-4xl font-normal text-slate-950 mt-2">Akses Halaman Dibatasi</h1>
            <p class="text-sm text-slate-600 mt-3 leading-relaxed">
                {{ $exception->getMessage() ?: 'Akun Anda tidak memiliki kewenangan untuk membuka halaman operasional ini. Silakan masuk menggunakan akun administrator atau operator yang sesuai.' }}
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('home') }}" class="px-6 py-2.5 text-sm font-medium bg-[#0F1B2D] text-white hover:bg-[#0F766E] transition-colors">
                    Kembali ke Beranda
                </a>
                <a href="{{ route('schedules.public') }}" class="px-6 py-2.5 text-sm font-medium border border-slate-300 text-slate-900 hover:bg-slate-100 transition-colors">
                    Lihat Jadwal Keberangkatan
                </a>
            </div>
        </div>
    </section>
@endsection
