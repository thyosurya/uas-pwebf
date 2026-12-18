@extends('layouts.admin')

@section('title', 'Rute dan Tarif — TransLoka')
@section('page_title', 'Master Rute dan Tarif')
@section('page_subtitle', 'Atur koridor perjalanan, daftar halte singgah, jarak tempuh, dan tarif resmi.')

@section('header_actions')
    <a href="{{ route('admin.routes.create') }}" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider bg-[#0F1B2D] text-white hover:bg-[#0F766E] transition-colors">
        Tambah Rute
    </a>
@endsection

@section('content')
    <div class="grid grid-cols-2 lg:grid-cols-4 border-t border-l border-slate-300 bg-white">
        <div class="p-4 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Koridor</div>
            <div class="font-serif text-2xl font-medium text-slate-950 mt-1">{{ $summary['total'] }}</div>
        </div>
        <div class="p-4 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Koridor Aktif</div>
            <div class="font-serif text-2xl font-medium text-[#0F766E] mt-1">{{ $summary['active'] }}</div>
        </div>
        <div class="p-4 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Rata-Rata Tarif</div>
            <div class="font-serif text-2xl font-medium text-slate-950 mt-1">Rp {{ number_format($summary['avg_fare'], 0, ',', '.') }}</div>
        </div>
        <div class="p-4 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Hasil Saringan</div>
            <div class="font-serif text-2xl font-medium text-slate-950 mt-1">{{ $summary['filtered'] }}</div>
        </div>
    </div>

    <form action="{{ route('admin.routes.index') }}" method="GET" class="bg-white border border-slate-200 p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
        <div class="lg:col-span-3">
            <label for="rt_q" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Cari Kode atau Nama Rute</label>
            <input id="rt_q" type="text" name="q" value="{{ request('q') }}" placeholder="Contoh: TK-01, UNG" class="w-full border border-slate-300 px-3 py-2 text-xs">
        </div>
        <div class="lg:col-span-2">
            <label for="rt_cat" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Kategori</label>
            <select id="rt_cat" name="category" class="w-full border border-slate-300 bg-white px-3 py-2 text-xs">
                <option value="">Semua kategori</option>
                @foreach(['Angkot', 'Bentor Listrik', 'Mikrobus', 'Shuttle'] as $cat)
                    <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-2">
            <label for="rt_orig" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Terminal Asal</label>
            <select id="rt_orig" name="origin_terminal_id" class="w-full border border-slate-300 bg-white px-3 py-2 text-xs">
                <option value="">Semua asal</option>
                @foreach($terminals as $t)
                    <option value="{{ $t->id }}" @selected((string) request('origin_terminal_id') === (string) $t->id)>{{ $t->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-1">
            <label for="rt_status" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Status</label>
            <select id="rt_status" name="status" class="w-full border border-slate-300 bg-white px-2.5 py-2 text-xs">
                <option value="">Semua</option>
                <option value="active" @selected(request('status') === 'active')>Aktif</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
            </select>
        </div>
        <div class="lg:col-span-2">
            <label for="rt_sort" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Urutkan</label>
            <select id="rt_sort" name="sort" class="w-full border border-slate-300 bg-white px-3 py-2 text-xs">
                <option value="code" @selected(request('sort', 'code') === 'code')>Kode A–Z</option>
                <option value="fare_asc" @selected(request('sort') === 'fare_asc')>Tarif Terendah</option>
                <option value="fare_desc" @selected(request('sort') === 'fare_desc')>Tarif Tertinggi</option>
                <option value="distance_desc" @selected(request('sort') === 'distance_desc')>Jarak Terjauh</option>
            </select>
        </div>
        <div class="lg:col-span-2 flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2 text-xs font-semibold uppercase tracking-wider bg-[#0F1B2D] text-white hover:bg-[#0F766E] cursor-pointer">Saring</button>
            @if(request()->hasAny(['q', 'category', 'origin_terminal_id', 'status', 'sort']))
                <a href="{{ route('admin.routes.index') }}" class="px-3 py-2 text-xs border border-slate-300 text-slate-700 hover:bg-slate-100">Reset</a>
            @endif
        </div>
    </form>

    <div class="bg-white border border-slate-200 overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-600">
                    <th class="px-4 py-3.5">Kode</th>
                    <th class="px-4 py-3.5">Nama Koridor dan Trayek</th>
                    <th class="px-4 py-3.5">Kategori</th>
                    <th class="px-4 py-3.5">Jarak dan Durasi</th>
                    <th class="px-4 py-3.5">Tarif</th>
                    <th class="px-4 py-3.5">Jadwal</th>
                    <th class="px-4 py-3.5">Status</th>
                    <th class="px-4 py-3.5 text-right">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($routes as $route)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-4 whitespace-nowrap">
                            <span class="font-mono text-xs font-medium px-2.5 py-1 text-white" style="background-color: {{ $route->corridor_color }}">{{ $route->code }}</span>
                        </td>
                        <td class="px-4 py-4">
                            <div class="font-medium text-slate-900">{{ $route->name }}</div>
                            <div class="text-xs text-slate-600">{{ $route->originTerminal->name }} ke {{ $route->destinationTerminal->name }}</div>
                        </td>
                        <td class="px-4 py-4 text-slate-700 whitespace-nowrap">{{ $route->vehicle_category }}</td>
                        <td class="px-4 py-4 text-xs text-slate-600 whitespace-nowrap">{{ $route->distance_km }} km ({{ $route->estimated_minutes }} menit)</td>
                        <td class="px-4 py-4 font-medium text-slate-900 whitespace-nowrap">{{ $route->formattedFare() }}</td>
                        <td class="px-4 py-4 font-mono text-xs text-slate-600 whitespace-nowrap">{{ $route->schedules_count }}</td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <form action="{{ route('admin.routes.toggle', $route) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" title="Klik untuk mengubah status rute" class="px-2.5 py-1 text-xs border cursor-pointer {{ $route->is_active ? 'border-teal-200 bg-teal-50 text-teal-800 hover:bg-teal-100' : 'border-slate-300 bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                    {{ $route->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-4 py-4 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.routes.edit', $route) }}" class="text-xs font-medium text-[#0F766E] underline underline-offset-4">Ubah</a>
                            <form action="{{ route('admin.routes.destroy', $route) }}" method="POST" class="inline" onsubmit="return confirm('Hapus rute ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-medium text-rose-700 underline underline-offset-4 cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-10 text-center text-slate-600">Tidak ada koridor rute yang cocok dengan filter pencarian.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($routes->hasPages())
        <div class="bg-white border border-slate-200 px-4 py-3">
            {{ $routes->links() }}
        </div>
    @endif
@endsection
