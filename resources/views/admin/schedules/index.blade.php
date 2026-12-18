@extends('layouts.admin')

@section('title', 'Jadwal Keberangkatan — TransLoka')
@section('page_title', 'Manajemen Jadwal Keberangkatan')
@section('page_subtitle', 'Atur penugasan rute, unit armada, pengemudi, duplikasi harian, serta pembaruan status perjalanan.')

@section('header_actions')
    <a href="{{ route('admin.schedules.create') }}" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider bg-[#0F1B2D] text-white hover:bg-[#0F766E] transition-colors">
        Buat Jadwal
    </a>
@endsection

@section('content')
    <div class="grid grid-cols-2 lg:grid-cols-4 border-t border-l border-slate-300 bg-white">
        <div class="p-4 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Jadwal</div>
            <div class="font-serif text-2xl font-medium text-slate-950 mt-1">{{ $summary['total'] }}</div>
        </div>
        <div class="p-4 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Terjadwal</div>
            <div class="font-serif text-2xl font-medium text-[#0F766E] mt-1">{{ $summary['scheduled'] }}</div>
        </div>
        <div class="p-4 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Dalam Perjalanan</div>
            <div class="font-serif text-2xl font-medium text-amber-700 mt-1">{{ $summary['departed'] }}</div>
        </div>
        <div class="p-4 border-r border-b border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Tiba di Tujuan</div>
            <div class="font-serif text-2xl font-medium text-slate-700 mt-1">{{ $summary['arrived'] }}</div>
        </div>
    </div>

    <form action="{{ route('admin.schedules.index') }}" method="GET" class="bg-white border border-slate-200 p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
        <div class="lg:col-span-3">
            <label for="sched_q" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Kata Kunci</label>
            <input id="sched_q" type="text" name="q" value="{{ request('q') }}" placeholder="Kode jadwal, koridor, unit, sopir" class="w-full border border-slate-300 px-3 py-2 text-xs">
        </div>
        <div class="lg:col-span-2">
            <label for="sched_route" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Koridor</label>
            <select id="sched_route" name="transit_route_id" class="w-full border border-slate-300 bg-white px-2.5 py-2 text-xs">
                <option value="">Semua koridor</option>
                @foreach($routes as $route)
                    <option value="{{ $route->id }}" @selected((string) request('transit_route_id') === (string) $route->id)>{{ $route->code }} — {{ $route->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-2">
            <label for="sched_from" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Dari Tanggal</label>
            <input id="sched_from" type="date" name="date_from" value="{{ request('date_from', request('date')) }}" class="w-full border border-slate-300 px-2.5 py-2 text-xs">
        </div>
        <div class="lg:col-span-2">
            <label for="sched_to" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Sampai Tanggal</label>
            <input id="sched_to" type="date" name="date_to" value="{{ request('date_to') }}" class="w-full border border-slate-300 px-2.5 py-2 text-xs">
        </div>
        <div class="lg:col-span-1">
            <label for="sched_status" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Status</label>
            <select id="sched_status" name="status" class="w-full border border-slate-300 bg-white px-2 py-2 text-xs">
                <option value="">Semua</option>
                @foreach(['scheduled' => 'Terjadwal', 'departed' => 'Berjalan', 'arrived' => 'Tiba', 'cancelled' => 'Batal'] as $val => $lbl)
                    <option value="{{ $val }}" @selected(request('status') === $val)>{{ $lbl }}</option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-2 flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2 text-xs font-semibold uppercase tracking-wider bg-[#0F1B2D] text-white hover:bg-[#0F766E] cursor-pointer">Saring</button>
            @if(request()->hasAny(['q', 'transit_route_id', 'vehicle_id', 'date', 'date_from', 'date_to', 'status', 'sort']))
                <a href="{{ route('admin.schedules.index') }}" class="px-3 py-2 text-xs border border-slate-300 text-slate-700 hover:bg-slate-100">Reset</a>
            @endif
        </div>
    </form>

    <div class="bg-white border border-slate-200 overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-600">
                    <th class="px-4 py-3.5">Kode</th>
                    <th class="px-4 py-3.5">Koridor Rute</th>
                    <th class="px-4 py-3.5">Armada dan Pengemudi</th>
                    <th class="px-4 py-3.5">Tanggal dan Jam</th>
                    <th class="px-4 py-3.5">Sisa Kursi</th>
                    <th class="px-4 py-3.5">Status Perjalanan</th>
                    <th class="px-4 py-3.5 text-right">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($schedules as $schedule)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-4 font-mono text-xs text-slate-800 whitespace-nowrap">{{ $schedule->schedule_code }}</td>
                        <td class="px-4 py-4">
                            <div class="font-medium text-slate-900">{{ $schedule->transitRoute->code }} — {{ $schedule->transitRoute->name }}</div>
                            <div class="text-xs text-slate-500">{{ $schedule->transitRoute->originTerminal->name }} ke {{ $schedule->transitRoute->destinationTerminal->name }}</div>
                        </td>
                        <td class="px-4 py-4">
                            <div class="text-slate-900">{{ $schedule->vehicle->unit_code }} ({{ $schedule->vehicle->plate_number }})</div>
                            <div class="text-xs text-slate-500">{{ $schedule->driver->name }}</div>
                        </td>
                        <td class="px-4 py-4 font-mono text-xs whitespace-nowrap">
                            <div>{{ $schedule->departure_date->format('d M Y') }}</div>
                            <div class="text-slate-500">{{ substr($schedule->departure_time, 0, 5) }} – {{ substr($schedule->arrival_time, 0, 5) }}</div>
                        </td>
                        <td class="px-4 py-4 font-mono whitespace-nowrap">
                            <div>{{ $schedule->available_seats }} kursi</div>
                            <div class="text-xs text-slate-500">{{ $schedule->bookings_count }} transaksi</div>
                        </td>
                        <td class="px-4 py-4">
                            <form action="{{ route('admin.schedules.status', $schedule) }}" method="POST" class="flex items-center gap-1.5">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="border border-slate-300 bg-white px-2 py-1 text-xs">
                                    @foreach(['scheduled' => 'Terjadwal', 'departed' => 'Dalam Perjalanan', 'arrived' => 'Tiba di Tujuan', 'cancelled' => 'Dibatalkan'] as $val => $lbl)
                                        <option value="{{ $val }}" @selected($schedule->status === $val)>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td class="px-4 py-4 text-right whitespace-nowrap space-x-2">
                            <form action="{{ route('admin.schedules.duplicate', $schedule) }}" method="POST" class="inline" onsubmit="return confirm('Salin jadwal ini untuk keberangkatan besok?')">
                                @csrf
                                <button type="submit" class="text-xs font-medium text-slate-700 underline underline-offset-4 hover:text-[#0F1B2D] cursor-pointer">Salin H+1</button>
                            </form>
                            <a href="{{ route('admin.schedules.edit', $schedule) }}" class="text-xs font-medium text-[#0F766E] underline underline-offset-4">Ubah</a>
                            <form action="{{ route('admin.schedules.destroy', $schedule) }}" method="POST" class="inline" onsubmit="return confirm('Hapus jadwal ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-medium text-rose-700 underline underline-offset-4 cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center text-slate-600">Tidak ada jadwal keberangkatan yang cocok dengan filter pencarian.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($schedules->hasPages())
        <div class="bg-white border border-slate-200 px-4 py-3">
            {{ $schedules->links() }}
        </div>
    @endif
@endsection
