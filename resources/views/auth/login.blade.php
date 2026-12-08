@extends('layouts.public')

@section('title', 'Masuk ke Sistem — TransLoka')

@section('content')
    <section class="py-16 px-6 sm:px-10 bg-[#F4F6F9] min-h-[75vh] flex items-center">
        <div class="max-w-4xl mx-auto w-full grid grid-cols-1 md:grid-cols-12 bg-white border border-slate-200">
            <div class="md:col-span-7 p-8 sm:p-10">
                <h1 class="text-4xl font-normal text-slate-950">Masuk ke TransLoka</h1>
                <p class="text-sm text-slate-600 mt-2">
                    Akses panel pengelolaan armada, penjadwalan rute, atau riwayat pemesanan tiket penumpang.
                </p>

                @if($errors->any())
                    <div class="mt-5 border border-rose-200 bg-rose-50 text-rose-900 px-4 py-3 text-sm">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.attempt') }}" method="POST" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Alamat Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-[#0F766E]">
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Kata Sandi</label>
                        <input id="password" type="password" name="password" required class="w-full border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-[#0F766E]">
                    </div>

                    <label class="flex items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" name="remember" class="border-slate-300">
                        <span>Pertahankan sesi masuk pada perangkat ini</span>
                    </label>

                    <button type="submit" class="w-full py-3 text-sm font-medium bg-[#0F1B2D] text-white hover:bg-[#0F766E] transition-colors cursor-pointer">
                        Masuk ke Akun
                    </button>
                </form>

                <div class="mt-6 pt-5 border-t border-slate-200 text-sm text-slate-600">
                    Belum memiliki akun penumpang?
                    <a href="{{ route('register') }}" class="font-medium text-[#0F766E] underline underline-offset-4">Daftar akun baru</a>
                </div>
            </div>

            <div class="md:col-span-5 bg-[#0F1B2D] text-slate-200 p-8 sm:p-10 flex flex-col justify-between">
                <div>
                    <h2 class="text-2xl font-normal text-white">Akun Pengujian Sistem</h2>
                    <p class="text-xs text-slate-400 mt-2 leading-relaxed">
                        Gunakan kredensial bawaan di bawah ini untuk menguji fitur pengelola maupun penumpang pada basis data MySQL.
                    </p>

                    <div class="mt-6 space-y-4 text-xs">
                        <div class="border-t border-slate-800 pt-3">
                            <div class="text-teal-300 font-semibold uppercase tracking-wider">Administrator Dinas</div>
                            <div class="font-mono text-white mt-1">admin@transloka.id</div>
                            <div class="font-mono text-slate-400">password123</div>
                        </div>

                        <div class="border-t border-slate-800 pt-3">
                            <div class="text-teal-300 font-semibold uppercase tracking-wider">Operator Loket</div>
                            <div class="font-mono text-white mt-1">operator@transloka.id</div>
                            <div class="font-mono text-slate-400">password123</div>
                        </div>

                        <div class="border-t border-slate-800 pt-3">
                            <div class="text-teal-300 font-semibold uppercase tracking-wider">Akun Penumpang</div>
                            <div class="font-mono text-white mt-1">penumpang@transloka.id</div>
                            <div class="font-mono text-slate-400">password123</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
