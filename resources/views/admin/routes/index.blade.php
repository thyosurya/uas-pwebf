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
    <div class="bg-white border border-slate-200 overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-600">
                    <th class="px-4 py-3.5">Kode</th>
                    <th class="px-4 py-3.5">Nama Koridor dan Trayek</th>
                    <th class="px-4 py-3.5">Kategori</th>
                    <th class="px-4 py-3.5">Jarak dan Durasi</th>
                    <th class="px-4 py-3.5">Tarif</th>
                    <th class="px-4 py-3.5">Status</th>
                    <th class="px-4 py-3.5 text-right">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach($routes as $route)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-4 whitespace-nowrap">
                            <span class="font-mono text-xs font-medium px-2.5 py-1 text-white" style="background-color: {{ $route->corridor_color }}">{{ $route->code }}</span>
                        </td>
                        <td class="px-4 py-4">
                            <div class="font-medium text-slate-900">{{ $route->name }}</div>
                            <div class="text-xs text-slate-600">{{ $route->originTerminal->name }} ke {{ $route->destinationTerminal->name }}</div>
                        </td>
                        <td class="px-4 py-4 text-slate-700">{{ $route->vehicle_category }}</td>
                        <td class="px-4 py-4 text-xs text-slate-600 whitespace-nowrap">{{ $route->distance_km }} km ({{ $route->estimated_minutes }} menit)</td>
                        <td class="px-4 py-4 font-medium text-slate-900 whitespace-nowrap">{{ $route->formattedFare() }}</td>
                        <td class="px-4 py-4">
                            <span class="px-2.5 py-1 text-xs border {{ $route->is_active ? 'border-teal-200 bg-teal-50 text-teal-800' : 'border-slate-200 bg-slate-100 text-slate-600' }}">
                                {{ $route->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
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
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
