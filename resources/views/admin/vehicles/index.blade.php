@extends('layouts.admin')

@section('title', 'Data Armada — TransLoka')
@section('page_title', 'Master Armada Kendaraan')
@section('page_subtitle', 'Kelola unit kendaraan lokal, kapasitas kursi, pengemudi tetap, dan status kelaikan operasi.')

@section('header_actions')
    <a href="{{ route('admin.vehicles.create') }}" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider bg-[#0F1B2D] text-white hover:bg-[#0F766E] transition-colors">
        Tambah Armada
    </a>
@endsection

@section('content')
    <div class="grid grid-cols-2 lg:grid-cols-4 border-t border-l border-slate-300 bg-white">
        <div class="p-4 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Armada</div>
            <div class="font-serif text-2xl font-medium text-slate-950 mt-1">{{ $summary['total'] }}</div>
        </div>
        <div class="p-4 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Siap Beroperasi</div>
            <div class="font-serif text-2xl font-medium text-[#0F766E] mt-1">{{ $summary['operating'] }}</div>
        </div>
        <div class="p-4 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Dalam Perawatan</div>
            <div class="font-serif text-2xl font-medium text-amber-700 mt-1">{{ $summary['maintenance'] }}</div>
        </div>
        <div class="p-4 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Kapasitas Aktif</div>
            <div class="font-serif text-2xl font-medium text-slate-950 mt-1">{{ $summary['total_capacity'] }} kursi</div>
        </div>
    </div>

    <form action="{{ route('admin.vehicles.index') }}" method="GET" class="bg-white border border-slate-200 p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
        <div class="lg:col-span-3">
            <label for="veh_q" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Cari Unit, Plat, Merek, atau Sopir</label>
            <input id="veh_q" type="text" name="q" value="{{ request('q') }}" placeholder="Contoh: ARM-01, DM 1042" class="w-full border border-slate-300 px-3 py-2 text-xs">
        </div>
        <div class="lg:col-span-2">
            <label for="veh_cat" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Kategori</label>
            <select id="veh_cat" name="category" class="w-full border border-slate-300 bg-white px-3 py-2 text-xs">
                <option value="">Semua kategori</option>
                @foreach(['Angkot', 'Bentor Listrik', 'Mikrobus', 'Shuttle'] as $cat)
                    <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-2">
            <label for="veh_status" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Status Kelaikan</label>
            <select id="veh_status" name="status" class="w-full border border-slate-300 bg-white px-3 py-2 text-xs">
                <option value="">Semua status</option>
                <option value="operating" @selected(request('status') === 'operating')>Beroperasi</option>
                <option value="maintenance" @selected(request('status') === 'maintenance')>Perawatan</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
            </select>
        </div>
        <div class="lg:col-span-2">
            <label for="veh_drv" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Penugasan Sopir</label>
            <select id="veh_drv" name="driver_state" class="w-full border border-slate-300 bg-white px-3 py-2 text-xs">
                <option value="">Semua</option>
                <option value="assigned" @selected(request('driver_state') === 'assigned')>Sudah ada sopir</option>
                <option value="unassigned" @selected(request('driver_state') === 'unassigned')>Belum ditugaskan</option>
            </select>
        </div>
        <div class="lg:col-span-1">
            <label for="veh_sort" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Urutkan</label>
            <select id="veh_sort" name="sort" class="w-full border border-slate-300 bg-white px-2 py-2 text-xs">
                <option value="unit_code" @selected(request('sort', 'unit_code') === 'unit_code')>Kode</option>
                <option value="capacity_desc" @selected(request('sort') === 'capacity_desc')>Kursi</option>
                <option value="year_desc" @selected(request('sort') === 'year_desc')>Tahun</option>
            </select>
        </div>
        <div class="lg:col-span-2 flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2 text-xs font-semibold uppercase tracking-wider bg-[#0F1B2D] text-white hover:bg-[#0F766E] cursor-pointer">Saring</button>
            @if(request()->hasAny(['q', 'category', 'status', 'driver_state', 'sort']))
                <a href="{{ route('admin.vehicles.index') }}" class="px-3 py-2 text-xs border border-slate-300 text-slate-700 hover:bg-slate-100">Reset</a>
            @endif
        </div>
    </form>

    <div class="bg-white border border-slate-200 overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-600">
                    <th class="px-4 py-3.5">Kode Unit</th>
                    <th class="px-4 py-3.5">Nomor Polisi</th>
                    <th class="px-4 py-3.5">Kategori dan Tipe</th>
                    <th class="px-4 py-3.5">Kapasitas</th>
                    <th class="px-4 py-3.5">Pengemudi</th>
                    <th class="px-4 py-3.5">Status</th>
                    <th class="px-4 py-3.5 text-right">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($vehicles as $vehicle)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-4 font-mono text-xs font-semibold text-slate-900 whitespace-nowrap">{{ $vehicle->unit_code }}</td>
                        <td class="px-4 py-4 font-mono text-xs text-slate-700 whitespace-nowrap">{{ $vehicle->plate_number }}</td>
                        <td class="px-4 py-4">
                            <div class="font-medium text-slate-900">{{ $vehicle->brand_model }}</div>
                            <div class="text-xs text-slate-500">{{ $vehicle->category }} — Tahun {{ $vehicle->manufacture_year }}</div>
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap">{{ $vehicle->seat_capacity }} kursi</td>
                        <td class="px-4 py-4 text-slate-700">{{ $vehicle->driver?->name ?? 'Belum ditugaskan' }}</td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <form action="{{ route('admin.vehicles.status', $vehicle) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="border border-slate-300 bg-white px-2 py-1 text-xs">
                                    @foreach(['operating' => 'Beroperasi', 'maintenance' => 'Perawatan', 'inactive' => 'Nonaktif'] as $val => $lbl)
                                        <option value="{{ $val }}" @selected($vehicle->status === $val)>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td class="px-4 py-4 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.vehicles.edit', $vehicle) }}" class="text-xs font-medium text-[#0F766E] underline underline-offset-4">Ubah</a>
                            <form action="{{ route('admin.vehicles.destroy', $vehicle) }}" method="POST" class="inline" onsubmit="return confirm('Hapus armada ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-medium text-rose-700 underline underline-offset-4 cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center text-slate-600">Tidak ada unit armada yang cocok dengan filter pencarian.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($vehicles->hasPages())
        <div class="bg-white border border-slate-200 px-4 py-3">
            {{ $vehicles->links() }}
        </div>
    @endif
@endsection
