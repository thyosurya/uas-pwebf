@extends('layouts.public')

@section('title', 'Daftar Akun Penumpang — TransLoka')

@section('content')
    <section class="py-16 px-6 sm:px-10 bg-[#F4F6F9] min-h-[75vh] flex items-center">
        <div class="max-w-lg mx-auto w-full bg-white border border-slate-200 p-8 sm:p-10">
            <h1 class="text-4xl font-normal text-slate-950">Pendaftaran Akun Penumpang</h1>
            <p class="text-sm text-slate-600 mt-2">
                Daftarkan akun pribadi untuk menyimpan riwayat pemesanan tiket perjalanan dan memantau status laporan layanan.
            </p>

            @if($errors->any())
                <div class="mt-5 border border-rose-200 bg-rose-50 text-rose-900 px-4 py-3 text-sm">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.store') }}" method="POST" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required class="w-full border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900">
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Alamat Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required class="w-full border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900">
                </div>

                <div>
                    <label for="phone" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Nomor Telepon</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required class="w-full border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900">
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Kata Sandi</label>
                    <input id="password" type="password" name="password" required class="w-full border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Konfirmasi Kata Sandi</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required class="w-full border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900">
                </div>

                <button type="submit" class="w-full py-3 text-sm font-medium bg-[#0F1B2D] text-white hover:bg-[#0F766E] transition-colors cursor-pointer">
                    Buat Akun Penumpang
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-200 text-sm text-slate-600">
                Sudah memiliki akun?
                <a href="{{ route('login') }}" class="font-medium text-[#0F766E] underline underline-offset-4">Masuk di sini</a>
            </div>
        </div>
    </section>
@endsection
