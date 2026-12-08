@extends('layouts.admin')

@section('title', ($driver->exists ? 'Ubah Pengemudi' : 'Tambah Pengemudi') . ' — TransLoka')
@section('page_title', $driver->exists ? 'Ubah Data Pengemudi' : 'Tambah Pengemudi Baru')

@section('content')
    <div class="max-w-2xl bg-white border border-slate-200 p-6 sm:p-8">
        <form action="{{ $driver->exists ? route('admin.drivers.update', $driver) : route('admin.drivers.store') }}" method="POST" class="space-y-4">
            @csrf
            @if($driver->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="license_number" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Nomor SIM</label>
                    <input id="license_number" type="text" name="license_number" value="{{ old('license_number', $driver->license_number) }}" required class="w-full border border-slate-300 px-3.5 py-2 text-sm font-mono">
                </div>
                <div>
                    <label for="status" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Status</label>
                    <select id="status" name="status" required class="w-full border border-slate-300 bg-white px-3.5 py-2 text-sm">
                        @foreach(['aktif' => 'Aktif', 'cuti' => 'Cuti', 'nonaktif' => 'Nonaktif'] as $val => $lbl)
                            <option value="{{ $val }}" @selected(old('status', $driver->status) === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name', $driver->name) }}" required class="w-full border border-slate-300 px-3.5 py-2 text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="phone" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Nomor Telepon</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone', $driver->phone) }}" required class="w-full border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label for="joined_at" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Tanggal Bergabung</label>
                    <input id="joined_at" type="date" name="joined_at" value="{{ old('joined_at', $driver->joined_at?->format('Y-m-d')) }}" class="w-full border border-slate-300 px-3.5 py-2 text-sm">
                </div>
            </div>

            <div>
                <label for="address" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Alamat Domisili</label>
                <input id="address" type="text" name="address" value="{{ old('address', $driver->address) }}" required class="w-full border border-slate-300 px-3.5 py-2 text-sm">
            </div>

            <div class="pt-4 flex items-center gap-3">
                <button type="submit" class="px-6 py-2.5 text-sm font-medium bg-[#0F1B2D] text-white hover:bg-[#0F766E] cursor-pointer">
                    Simpan Pengemudi
                </button>
                <a href="{{ route('admin.drivers.index') }}" class="px-5 py-2.5 text-sm border border-slate-300 text-slate-700 hover:bg-slate-100">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
