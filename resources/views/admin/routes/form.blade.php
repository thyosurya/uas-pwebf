@extends('layouts.admin')

@section('title', ($route->exists ? 'Ubah Rute' : 'Tambah Rute') . ' — TransLoka')
@section('page_title', $route->exists ? 'Ubah Data Rute' : 'Tambah Rute Baru')

@section('content')
    <div class="max-w-3xl bg-white border border-slate-200 p-6 sm:p-8">
        <form action="{{ $route->exists ? route('admin.routes.update', $route) : route('admin.routes.store') }}" method="POST" class="space-y-4">
            @csrf
            @if($route->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="code" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Kode Rute</label>
                    <input id="code" type="text" name="code" value="{{ old('code', $route->code) }}" placeholder="TK-01" required class="w-full border border-slate-300 px-3.5 py-2 text-sm font-mono uppercase">
                </div>
                <div>
                    <label for="vehicle_category" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Jenis Angkutan</label>
                    <select id="vehicle_category" name="vehicle_category" required class="w-full border border-slate-300 bg-white px-3.5 py-2 text-sm">
                        @foreach(['Angkot', 'Bentor Listrik', 'Mikrobus', 'Shuttle'] as $cat)
                            <option value="{{ $cat }}" @selected(old('vehicle_category', $route->vehicle_category) === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="corridor_color" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Warna Koridor</label>
                    <input id="corridor_color" type="color" name="corridor_color" value="{{ old('corridor_color', $route->corridor_color ?: '#0F766E') }}" class="w-full h-10 border border-slate-300 px-1 py-1 bg-white">
                </div>
            </div>

            <div>
                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Nama Koridor</label>
                <input id="name" type="text" name="name" value="{{ old('name', $route->name) }}" required class="w-full border border-slate-300 px-3.5 py-2 text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="origin_terminal_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Terminal Asal</label>
                    <select id="origin_terminal_id" name="origin_terminal_id" required class="w-full border border-slate-300 bg-white px-3.5 py-2 text-sm">
                        @foreach($terminals as $terminal)
                            <option value="{{ $terminal->id }}" @selected(old('origin_terminal_id', $route->origin_terminal_id) == $terminal->id)>{{ $terminal->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="destination_terminal_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Terminal Tujuan</label>
                    <select id="destination_terminal_id" name="destination_terminal_id" required class="w-full border border-slate-300 bg-white px-3.5 py-2 text-sm">
                        @foreach($terminals as $terminal)
                            <option value="{{ $terminal->id }}" @selected(old('destination_terminal_id', $route->destination_terminal_id) == $terminal->id)>{{ $terminal->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="stops_text" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Daftar Titik Singgah (pisahkan dengan koma)</label>
                <input id="stops_text" type="text" name="stops_text" value="{{ old('stops_text', is_array($route->stops) ? implode(', ', $route->stops) : '') }}" placeholder="Terminal Andalas, Halte Pasar Sentral, Halte Kampus UNG" class="w-full border border-slate-300 px-3.5 py-2 text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="distance_km" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Jarak (km)</label>
                    <input id="distance_km" type="number" step="0.1" name="distance_km" value="{{ old('distance_km', $route->distance_km) }}" required class="w-full border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label for="estimated_minutes" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Estimasi Durasi (menit)</label>
                    <input id="estimated_minutes" type="number" name="estimated_minutes" value="{{ old('estimated_minutes', $route->estimated_minutes) }}" required class="w-full border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label for="fare" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Tarif Resmi (Rp)</label>
                    <input id="fare" type="number" step="500" name="fare" value="{{ old('fare', $route->fare) }}" required class="w-full border border-slate-300 px-3.5 py-2 text-sm">
                </div>
            </div>

            <div>
                <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Deskripsi Koridor</label>
                <textarea id="description" name="description" rows="3" class="w-full border border-slate-300 px-3.5 py-2 text-sm">{{ old('description', $route->description) }}</textarea>
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $route->is_active))>
                <span>Koridor dalam status aktif beroperasi</span>
            </label>

            <div class="pt-4 flex items-center gap-3">
                <button type="submit" class="px-6 py-2.5 text-sm font-medium bg-[#0F1B2D] text-white hover:bg-[#0F766E] cursor-pointer">
                    Simpan Rute
                </button>
                <a href="{{ route('admin.routes.index') }}" class="px-5 py-2.5 text-sm border border-slate-300 text-slate-700 hover:bg-slate-100">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
