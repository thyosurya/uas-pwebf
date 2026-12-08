@extends('layouts.admin')

@section('title', 'Jadwal Keberangkatan — TransLoka')
@section('page_title', 'Manajemen Jadwal Keberangkatan')
@section('page_subtitle', 'Atur penugasan rute, unit armada, pengemudi, serta pembaruan status perjalanan.')

@section('header_actions')
    <a href="{{ route('admin.schedules.create') }}" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider bg-[#0F1B2D] text-white hover:bg-[#0F766E] transition-colors">
        Buat Jadwal
    </a>
@endsection

@section('content')
    <form action="{{ route('admin.schedules.index') }}" method="GET" class="bg-white border border-slate-200 p-4 flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-[200px]">
            <label for="sched_q" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Kata Kunci</label>
            <input id="sched_q" type="text" name="q" value="{{ request('q') }}" placeholder="Kode jadwal, koridor, atau unit" class="w-full border border-slate-300 px-3 py-2 text-xs">
        </div>
        <div>
            <label for="sched_date" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Tanggal</label>
            <input id="sched_date" type="date" name="date" value="{{ request('date') }}" class="border border-slate-300 px-3 py-2 text-xs">
        </div>
        <div>
            <label for="sched_status" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Status</label>
            <select id="sched_status" name="status" class="border border-slate-300 bg-white px-3 py-2 text-xs">
                <option value="">Semua status</option>
                @foreach(['scheduled' => 'Terjadwal', 'departed' => 'Dalam Perjalanan', 'arrived' => 'Tiba di Tujuan', 'cancelled' => 'Dibatalkan'] as $val => $lbl)
                    <option value="{{ $val }}" @selected(request('status') === $val)>{{ $lbl }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider bg-[#0F1B2D] text-white cursor-pointer">Saring</button>
        @if(request()->filled('q') || request()->filled('date') || request()->filled('status'))
            <a href="{{ route('admin.schedules.index') }}" class="px-3 py-2 text-xs border border-slate-300 text-slate-700">Reset</a>
        @endif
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
                @foreach($schedules as $schedule)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-4 font-mono text-xs text-slate-800">{{ $schedule->schedule_code }}</td>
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
                        <td class="px-4 py-4 font-mono">{{ $schedule->available_seats }} kursi</td>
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
                            <a href="{{ route('admin.schedules.edit', $schedule) }}" class="text-xs font-medium text-[#0F766E] underline underline-offset-4">Ubah</a>
                            <form action="{{ route('admin.schedules.destroy', $schedule) }}" method="POST" class="inline" onsubmit="return confirm('Hapus jadwal ini?')">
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
