@extends('layouts.admin')

@section('title', 'Data Pengemudi — TransLoka')
@section('page_title', 'Master Pengemudi')
@section('page_subtitle', 'Kelola data pengemudi resmi, nomor SIM, kontak, penugasan, dan status aktif.')

@section('header_actions')
    <a href="{{ route('admin.drivers.create') }}" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider bg-[#0F1B2D] text-white hover:bg-[#0F766E] transition-colors">
        Tambah Pengemudi
    </a>
@endsection

@section('content')
    <div class="grid grid-cols-2 lg:grid-cols-4 border-t border-l border-slate-300 bg-white">
        <div class="p-4 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Pengemudi</div>
            <div class="font-serif text-2xl font-medium text-slate-950 mt-1">{{ $summary['total'] }}</div>
        </div>
        <div class="p-4 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Status Aktif</div>
            <div class="font-serif text-2xl font-medium text-[#0F766E] mt-1">{{ $summary['aktif'] }}</div>
        </div>
        <div class="p-4 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Sedang Cuti</div>
            <div class="font-serif text-2xl font-medium text-amber-700 mt-1">{{ $summary['cuti'] }}</div>
        </div>
        <div class="p-4 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Nonaktif</div>
            <div class="font-serif text-2xl font-medium text-slate-600 mt-1">{{ $summary['nonaktif'] }}</div>
        </div>
    </div>

    <form action="{{ route('admin.drivers.index') }}" method="GET" class="bg-white border border-slate-200 p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
        <div class="lg:col-span-5">
            <label for="drv_q" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Cari Nama, Nomor SIM, Telepon, atau Alamat</label>
            <input id="drv_q" type="text" name="q" value="{{ request('q') }}" placeholder="Contoh: Ridwan, SIM-B1" class="w-full border border-slate-300 px-3 py-2 text-xs">
        </div>
        <div class="lg:col-span-2">
            <label for="drv_status" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Status</label>
            <select id="drv_status" name="status" class="w-full border border-slate-300 bg-white px-3 py-2 text-xs">
                <option value="">Semua status</option>
                @foreach(['aktif' => 'Aktif', 'cuti' => 'Cuti', 'nonaktif' => 'Nonaktif'] as $val => $lbl)
                    <option value="{{ $val }}" @selected(request('status') === $val)>{{ $lbl }}</option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-3">
            <label for="drv_sort" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Urutkan</label>
            <select id="drv_sort" name="sort" class="w-full border border-slate-300 bg-white px-3 py-2 text-xs">
                <option value="name" @selected(request('sort', 'name') === 'name')>Nama A–Z</option>
                <option value="schedules_desc" @selected(request('sort') === 'schedules_desc')>Jadwal Terbanyak</option>
                <option value="joined_desc" @selected(request('sort') === 'joined_desc')>Bergabung Terbaru</option>
            </select>
        </div>
        <div class="lg:col-span-2 flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2 text-xs font-semibold uppercase tracking-wider bg-[#0F1B2D] text-white hover:bg-[#0F766E] cursor-pointer">Saring</button>
            @if(request()->hasAny(['q', 'status', 'sort']))
                <a href="{{ route('admin.drivers.index') }}" class="px-3 py-2 text-xs border border-slate-300 text-slate-700 hover:bg-slate-100">Reset</a>
            @endif
        </div>
    </form>

    <div class="bg-white border border-slate-200 overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-600">
                    <th class="px-4 py-3.5">Nomor SIM</th>
                    <th class="px-4 py-3.5">Nama Lengkap</th>
                    <th class="px-4 py-3.5">Telepon</th>
                    <th class="px-4 py-3.5">Alamat</th>
                    <th class="px-4 py-3.5">Armada &amp; Trip</th>
                    <th class="px-4 py-3.5">Status</th>
                    <th class="px-4 py-3.5 text-right">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($drivers as $driver)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-4 font-mono text-xs text-slate-700 whitespace-nowrap">{{ $driver->license_number }}</td>
                        <td class="px-4 py-4 font-medium text-slate-900">{{ $driver->name }}</td>
                        <td class="px-4 py-4 font-mono text-xs text-slate-700 whitespace-nowrap">{{ $driver->phone }}</td>
                        <td class="px-4 py-4 text-slate-600 text-xs">{{ $driver->address }}</td>
                        <td class="px-4 py-4 font-mono text-xs text-slate-600 whitespace-nowrap">
                            {{ $driver->vehicles_count }} unit, {{ $driver->schedules_count }} jadwal
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <form action="{{ route('admin.drivers.status', $driver) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="border border-slate-300 bg-white px-2 py-1 text-xs">
                                    @foreach(['aktif' => 'Aktif', 'cuti' => 'Cuti', 'nonaktif' => 'Nonaktif'] as $val => $lbl)
                                        <option value="{{ $val }}" @selected($driver->status === $val)>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                            </form>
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
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center text-slate-600">Tidak ada pengemudi yang cocok dengan filter pencarian.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($drivers->hasPages())
        <div class="bg-white border border-slate-200 px-4 py-3">
            {{ $drivers->links() }}
        </div>
    @endif
@endsection
