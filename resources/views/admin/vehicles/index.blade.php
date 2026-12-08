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
                @foreach($vehicles as $vehicle)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-4 font-mono text-xs font-semibold text-slate-900">{{ $vehicle->unit_code }}</td>
                        <td class="px-4 py-4 font-mono text-xs text-slate-700">{{ $vehicle->plate_number }}</td>
                        <td class="px-4 py-4">
                            <div class="font-medium text-slate-900">{{ $vehicle->brand_model }}</div>
                            <div class="text-xs text-slate-500">{{ $vehicle->category }} — Tahun {{ $vehicle->manufacture_year }}</div>
                        </td>
                        <td class="px-4 py-4">{{ $vehicle->seat_capacity }} kursi</td>
                        <td class="px-4 py-4 text-slate-700">{{ $vehicle->driver?->name ?? 'Belum ditugaskan' }}</td>
                        <td class="px-4 py-4">
                            <span class="px-2.5 py-1 text-xs border {{ $vehicle->status === 'operating' ? 'border-teal-200 bg-teal-50 text-teal-800' : ($vehicle->status === 'maintenance' ? 'border-amber-200 bg-amber-50 text-amber-800' : 'border-slate-200 bg-slate-100 text-slate-600') }}">
                                {{ $vehicle->statusLabel() }}
                            </span>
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
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
