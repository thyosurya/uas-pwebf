@extends('layouts.admin')

@section('title', 'Data Pengemudi — TransLoka')
@section('page_title', 'Master Pengemudi')
@section('page_subtitle', 'Kelola data pengemudi resmi, nomor SIM, kontak, dan status penugasan.')

@section('header_actions')
    <a href="{{ route('admin.drivers.create') }}" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider bg-[#0F1B2D] text-white hover:bg-[#0F766E] transition-colors">
        Tambah Pengemudi
    </a>
@endsection

@section('content')
    <div class="bg-white border border-slate-200 overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-600">
                    <th class="px-4 py-3.5">Nomor SIM</th>
                    <th class="px-4 py-3.5">Nama Lengkap</th>
                    <th class="px-4 py-3.5">Telepon</th>
                    <th class="px-4 py-3.5">Alamat</th>
                    <th class="px-4 py-3.5">Status</th>
                    <th class="px-4 py-3.5 text-right">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach($drivers as $driver)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-4 font-mono text-xs text-slate-700">{{ $driver->license_number }}</td>
                        <td class="px-4 py-4 font-medium text-slate-900">{{ $driver->name }}</td>
                        <td class="px-4 py-4 font-mono text-xs text-slate-700">{{ $driver->phone }}</td>
                        <td class="px-4 py-4 text-slate-600 text-xs">{{ $driver->address }}</td>
                        <td class="px-4 py-4">
                            <span class="px-2.5 py-1 text-xs uppercase border {{ $driver->status === 'aktif' ? 'border-teal-200 bg-teal-50 text-teal-800' : 'border-slate-200 bg-slate-100 text-slate-600' }}">
                                {{ $driver->status }}
                            </span>
                        </td>
                        <td class="px-4 py-4 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.drivers.edit', $driver) }}" class="text-xs font-medium text-[#0F766E] underline underline-offset-4">Ubah</a>
                            <form action="{{ route('admin.drivers.destroy', $driver) }}" method="POST" class="inline" onsubmit="return confirm('Hapus data pengemudi ini?')">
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
