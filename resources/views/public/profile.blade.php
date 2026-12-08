@extends('layouts.public')

@section('title', 'Profil Akun — TransLoka')

@section('content')
    <section class="bg-[#F4F6F9] border-b border-slate-200 py-14 px-6 sm:px-10">
        <div class="max-w-5xl mx-auto">
            <h1 class="text-4xl font-normal text-slate-950">Pengaturan Profil Akun</h1>
            <p class="text-sm text-slate-600 mt-1">
                Perbarui nama tampilan, nomor kontak pemesanan, atau kata sandi untuk akun {{ $user->email }}.
            </p>
        </div>
    </section>

    <section class="py-12 px-6 sm:px-10 bg-white">
        <div class="max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
            <div class="border border-slate-200 p-6 sm:p-8">
                <h2 class="text-2xl font-medium text-slate-950 mb-5">Identitas Pengguna</h2>

                @if($errors->has('name') || $errors->has('phone'))
                    <div class="mb-4 border border-rose-200 bg-rose-50 text-rose-900 px-4 py-3 text-sm">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach(['name', 'phone'] as $field)
                                @error($field)
                                    <li>{{ $message }}</li>
                                @enderror
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="profile_email" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Email Terdaftar</label>
                        <input id="profile_email" type="email" value="{{ $user->email }}" disabled class="w-full border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-500">
                    </div>

                    <div>
                        <label for="profile_name" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Nama Lengkap</label>
                        <input id="profile_name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-[#0F766E]">
                    </div>

                    <div>
                        <label for="profile_phone" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Nomor Telepon</label>
                        <input id="profile_phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" required class="w-full border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-[#0F766E]">
                    </div>

                    <button type="submit" class="px-6 py-2.5 text-sm font-medium bg-[#0F1B2D] text-white hover:bg-[#0F766E] transition-colors cursor-pointer">
                        Simpan Perubahan Profil
                    </button>
                </form>
            </div>

            <div class="border border-slate-200 p-6 sm:p-8">
                <h2 class="text-2xl font-medium text-slate-950 mb-5">Ubah Kata Sandi</h2>

                @if($errors->has('current_password') || $errors->has('password'))
                    <div class="mb-4 border border-rose-200 bg-rose-50 text-rose-900 px-4 py-3 text-sm">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach(['current_password', 'password'] as $field)
                                @error($field)
                                    <li>{{ $message }}</li>
                                @enderror
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('profile.password') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current_password" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Kata Sandi Saat Ini</label>
                        <input id="current_password" type="password" name="current_password" required class="w-full border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-[#0F766E]">
                    </div>

                    <div>
                        <label for="new_password" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Kata Sandi Baru</label>
                        <input id="new_password" type="password" name="password" required class="w-full border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-[#0F766E]">
                    </div>

                    <div>
                        <label for="new_password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Konfirmasi Kata Sandi Baru</label>
                        <input id="new_password_confirmation" type="password" name="password_confirmation" required class="w-full border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-[#0F766E]">
                    </div>

                    <button type="submit" class="px-6 py-2.5 text-sm font-medium border border-slate-300 text-slate-900 hover:bg-slate-100 transition-colors cursor-pointer">
                        Perbarui Kata Sandi
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection
