@extends('layouts.admin')

@section('title', ($vehicle->exists ? 'Ubah Armada' : 'Tambah Armada') . ' — TransLoka')
@section('page_title', $vehicle->exists ? 'Ubah Data Armada' : 'Tambah Armada Baru')

@section('content')
    <div class="max-w-2xl bg-white border border-slate-200 p-6 sm:p-8">
        <form action="{{ $vehicle->exists ? route('admin.vehicles.update', $vehicle) : route('admin.vehicles.store') }}" method="POST" class="space-y-4">
            @csrf
            @if($vehicle->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="unit_code" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Kode Unit</label>
                    <input id="unit_code" type="text" name="unit_code" value="{{ old('unit_code', $vehicle->unit_code) }}" placeholder="ARM-08" required class="w-full border border-slate-300 px-3.5 py-2 text-sm font-mono uppercase">
                </div>
                <div>
                    <label for="plate_number" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Nomor Polisi</label>
                    <input id="plate_number" type="text" name="plate_number" value="{{ old('plate_number', $vehicle->plate_number) }}" placeholder="DM 1234 AA" required class="w-full border border-slate-300 px-3.5 py-2 text-sm font-mono uppercase">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="category" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Kategori</label>
                    <select id="category" name="category" required class="w-full border border-slate-300 bg-white px-3.5 py-2 text-sm">
                        @foreach(['Angkot', 'Bentor Listrik', 'Mikrobus', 'Shuttle'] as $cat)
                            <option value="{{ $cat }}" @selected(old('category', $vehicle->category) === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="brand_model" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Merek dan Tipe</label>
                    <input id="brand_model" type="text" name="brand_model" value="{{ old('brand_model', $vehicle->brand_model) }}" required class="w-full border border-slate-300 px-3.5 py-2 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="seat_capacity" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Kapasitas Kursi</label>
                    <input id="seat_capacity" type="number" name="seat_capacity" value="{{ old('seat_capacity', $vehicle->seat_capacity) }}" required class="w-full border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label for="manufacture_year" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Tahun</label>
                    <input id="manufacture_year" type="number" name="manufacture_year" value="{{ old('manufacture_year', $vehicle->manufacture_year) }}" required class="w-full border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label for="status" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Status</label>
                    <select id="status" name="status" required class="w-full border border-slate-300 bg-white px-3.5 py-2 text-sm">
                        @foreach(['operating' => 'Beroperasi', 'maintenance' => 'Perawatan', 'inactive' => 'Nonaktif'] as $val => $lbl)
                            <option value="{{ $val }}" @selected(old('status', $vehicle->status) === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="driver_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Pengemudi Penanggung Jawab</label>
                <select id="driver_id" name="driver_id" class="w-full border border-slate-300 bg-white px-3.5 py-2 text-sm">
                    <option value="">Belum ditugaskan</option>
                    @foreach($drivers as $driver)
                        <option value="{{ $driver->id }}" @selected(old('driver_id', $vehicle->driver_id) == $driver->id)>{{ $driver->name }} ({{ $driver->license_number }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="notes" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Catatan Kondisi</label>
                <textarea id="notes" name="notes" rows="2" class="w-full border border-slate-300 px-3.5 py-2 text-sm">{{ old('notes', $vehicle->notes) }}</textarea>
            </div>

            <div class="pt-4 flex items-center gap-3">
                <button type="submit" class="px-6 py-2.5 text-sm font-medium bg-[#0F1B2D] text-white hover:bg-[#0F766E] cursor-pointer">
                    Simpan Armada
                </button>
                <a href="{{ route('admin.vehicles.index') }}" class="px-5 py-2.5 text-sm border border-slate-300 text-slate-700 hover:bg-slate-100">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
