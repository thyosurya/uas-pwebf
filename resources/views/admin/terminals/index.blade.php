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
    <div class="grid grid-cols-2 lg:grid-cols-4 border-t border-l border-slate-300 bg-white">
        <div class="p-4 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Fasilitas</div>
            <div class="font-serif text-2xl font-medium text-slate-950 mt-1">{{ $summary['total'] }}</div>
        </div>
        <div class="p-4 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Aktif Melayani</div>
            <div class="font-serif text-2xl font-medium text-[#0F766E] mt-1">{{ $summary['active'] }}</div>
        </div>
        <div class="p-4 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Nonaktif</div>
            <div class="font-serif text-2xl font-medium text-slate-700 mt-1">{{ $summary['inactive'] }}</div>
        </div>
        <div class="p-4 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Hasil Saringan</div>
            <div class="font-serif text-2xl font-medium text-slate-950 mt-1">{{ $summary['filtered'] }}</div>
        </div>
    </div>

    <form action="{{ route('admin.terminals.index') }}" method="GET" class="bg-white border border-slate-200 p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
        <div class="lg:col-span-4">
            <label for="term_q" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Cari Kode, Nama, atau Kecamatan</label>
            <input id="term_q" type="text" name="q" value="{{ request('q') }}" placeholder="Contoh: TRM-AND, Limboto" class="w-full border border-slate-300 px-3 py-2 text-xs">
        </div>
        <div class="lg:col-span-2">
            <label for="term_type" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Jenis</label>
            <select id="term_type" name="type" class="w-full border border-slate-300 bg-white px-3 py-2 text-xs">
                <option value="">Semua jenis</option>
                @foreach(['terminal' => 'Terminal', 'halte' => 'Halte', 'pelabuhan' => 'Pelabuhan', 'kampus' => 'Kampus'] as $val => $lbl)
                    <option value="{{ $val }}" @selected(request('type') === $val)>{{ $lbl }}</option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-2">
            <label for="term_status" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Status</label>
            <select id="term_status" name="status" class="w-full border border-slate-300 bg-white px-3 py-2 text-xs">
                <option value="">Semua status</option>
                <option value="active" @selected(request('status') === 'active')>Aktif</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
            </select>
        </div>
        <div class="lg:col-span-2">
            <label for="term_sort" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Urutkan</label>
            <select id="term_sort" name="sort" class="w-full border border-slate-300 bg-white px-3 py-2 text-xs">
                <option value="code" @selected(request('sort', 'code') === 'code')>Kode A–Z</option>
                <option value="name" @selected(request('sort') === 'name')>Nama A–Z</option>
                <option value="district" @selected(request('sort') === 'district')>Kecamatan</option>
                <option value="newest" @selected(request('sort') === 'newest')>Terbaru</option>
            </select>
        </div>
        <div class="lg:col-span-2 flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2 text-xs font-semibold uppercase tracking-wider bg-[#0F1B2D] text-white hover:bg-[#0F766E] cursor-pointer">Saring</button>
            @if(request()->hasAny(['q', 'type', 'status', 'sort']))
                <a href="{{ route('admin.terminals.index') }}" class="px-3 py-2 text-xs border border-slate-300 text-slate-700 hover:bg-slate-100">Reset</a>
            @endif
        </div>
    </form>

    <div class="bg-white border border-slate-200 overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-600">
                    <th class="px-4 py-3.5">Kode</th>
                    <th class="px-4 py-3.5">Nama Terminal / Halte</th>
                    <th class="px-4 py-3.5">Jenis</th>
                    <th class="px-4 py-3.5">Kecamatan dan Alamat</th>
                    <th class="px-4 py-3.5">Keterhubungan Rute</th>
                    <th class="px-4 py-3.5">Status</th>
                    <th class="px-4 py-3.5 text-right">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($terminals as $terminal)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-4 font-mono text-xs text-slate-700 whitespace-nowrap">{{ $terminal->code }}</td>
                        <td class="px-4 py-4 font-medium text-slate-900">{{ $terminal->name }}</td>
                        <td class="px-4 py-4 uppercase text-xs text-slate-600">{{ $terminal->type }}</td>
                        <td class="px-4 py-4">
                            <div class="text-slate-900">{{ $terminal->district }}</div>
                            <div class="text-xs text-slate-500">{{ $terminal->address }}</div>
                        </td>
                        <td class="px-4 py-4 font-mono text-xs text-slate-600 whitespace-nowrap">
                            {{ $terminal->origin_routes_count }} asal, {{ $terminal->destination_routes_count }} tujuan
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <form action="{{ route('admin.terminals.toggle', $terminal) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" title="Klik untuk mengubah status aktif" class="px-2.5 py-1 text-xs border cursor-pointer {{ $terminal->is_active ? 'border-teal-200 bg-teal-50 text-teal-800 hover:bg-teal-100' : 'border-slate-300 bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                    {{ $terminal->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </form>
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
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center text-slate-600">Tidak ada terminal atau halte yang cocok dengan filter pencarian.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($terminals->hasPages())
        <div class="bg-white border border-slate-200 px-4 py-3">
            {{ $terminals->links() }}
        </div>
    @endif
@endsection
