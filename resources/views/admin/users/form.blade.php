@extends('layouts.admin')

@section('title', ($user->exists ? 'Ubah Pengguna' : 'Tambah Pengguna') . ' — TransLoka')
@section('page_title', $user->exists ? 'Ubah Data Pengguna' : 'Tambah Pengguna Baru')

@section('content')
    <div class="max-w-2xl bg-white border border-slate-200 p-6 sm:p-8">
        <form action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" method="POST" class="space-y-4">
            @csrf
            @if($user->exists)
                @method('PUT')
            @endif

            <div>
                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full border border-slate-300 px-3.5 py-2 text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Alamat Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label for="phone" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Nomor Telepon</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full border border-slate-300 px-3.5 py-2 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="role" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Peran Sistem</label>
                    <select id="role" name="role" required class="w-full border border-slate-300 bg-white px-3.5 py-2 text-sm">
                        @foreach(['admin' => 'Administrator', 'operator' => 'Operator Loket', 'passenger' => 'Penumpang'] as $val => $lbl)
                            <option value="{{ $val }}" @selected(old('role', $user->role) === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">
                        {{ $user->exists ? 'Kata Sandi Baru (Opsional)' : 'Kata Sandi' }}
                    </label>
                    <input id="password" type="password" name="password" @if(! $user->exists) required @endif class="w-full border border-slate-300 px-3.5 py-2 text-sm">
                </div>
            </div>

            <div class="pt-4 flex items-center gap-3">
                <button type="submit" class="px-6 py-2.5 text-sm font-medium bg-[#0F1B2D] text-white hover:bg-[#0F766E] cursor-pointer">
                    Simpan Pengguna
                </button>
                <a href="{{ route('admin.users.index') }}" class="px-5 py-2.5 text-sm border border-slate-300 text-slate-700 hover:bg-slate-100">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
