@extends('layouts.admin')

@section('title', 'Terminal dan Halte — TransLoka')
@section('page_title', 'Master Terminal dan Halte')
@section('page_subtitle', 'Kelola titik keberangkatan, halte singgah, pelabuhan, dan terminal kawasan.')

@section('header_actions')
    <a href="{{ route('admin.terminals.create') }}" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider bg-[#0F1B2D] text-white hover:bg-[#0F766E] transition-colors">
        Tambah Terminal
    </a>
@endsection

@section('content')
    <div class="bg-white border border-slate-200 overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-600">
                    <th class="px-4 py-3.5">Kode</th>
                    <th class="px-4 py-3.5">Nama Terminal / Halte</th>
                    <th class="px-4 py-3.5">Jenis</th>
                    <th class="px-4 py-3.5">Kecamatan dan Alamat</th>
                    <th class="px-4 py-3.5">Status</th>
                    <th class="px-4 py-3.5 text-right">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach($terminals as $terminal)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-4 font-mono text-xs text-slate-700">{{ $terminal->code }}</td>
                        <td class="px-4 py-4 font-medium text-slate-900">{{ $terminal->name }}</td>
                        <td class="px-4 py-4 uppercase text-xs text-slate-600">{{ $terminal->type }}</td>
                        <td class="px-4 py-4">
                            <div class="text-slate-900">{{ $terminal->district }}</div>
                            <div class="text-xs text-slate-500">{{ $terminal->address }}</div>
                        </td>
                        <td class="px-4 py-4">
                            <span class="px-2.5 py-1 text-xs border {{ $terminal->is_active ? 'border-teal-200 bg-teal-50 text-teal-800' : 'border-slate-200 bg-slate-100 text-slate-600' }}">
                                {{ $terminal->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-4 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.terminals.edit', $terminal) }}" class="text-xs font-medium text-[#0F766E] underline underline-offset-4">Ubah</a>
                            <form action="{{ route('admin.terminals.destroy', $terminal) }}" method="POST" class="inline" onsubmit="return confirm('Hapus terminal ini dari basis data?')">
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
