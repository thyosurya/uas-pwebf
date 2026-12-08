@extends('layouts.admin')

@section('title', ($schedule->exists ? 'Ubah Jadwal' : 'Buat Jadwal') . ' — TransLoka')
@section('page_title', $schedule->exists ? 'Ubah Jadwal Keberangkatan' : 'Buat Jadwal Keberangkatan')

@section('content')
    <div class="max-w-2xl bg-white border border-slate-200 p-6 sm:p-8">
        <form action="{{ $schedule->exists ? route('admin.schedules.update', $schedule) : route('admin.schedules.store') }}" method="POST" class="space-y-4">
            @csrf
            @if($schedule->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="schedule_code" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Kode Jadwal</label>
                    <input id="schedule_code" type="text" name="schedule_code" value="{{ old('schedule_code', $schedule->schedule_code) }}" placeholder="JDW-0301" required class="w-full border border-slate-300 px-3.5 py-2 text-sm font-mono uppercase">
                </div>
                <div>
                    <label for="departure_date" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Tanggal Keberangkatan</label>
                    <input id="departure_date" type="date" name="departure_date" value="{{ old('departure_date', $schedule->departure_date?->format('Y-m-d')) }}" required class="w-full border border-slate-300 px-3.5 py-2 text-sm">
                </div>
            </div>

            <div>
                <label for="transit_route_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Koridor Rute</label>
                <select id="transit_route_id" name="transit_route_id" required class="w-full border border-slate-300 bg-white px-3.5 py-2 text-sm">
                    @foreach($routes as $route)
                        <option value="{{ $route->id }}" @selected(old('transit_route_id', $schedule->transit_route_id) == $route->id)>{{ $route->code }} — {{ $route->name }} ({{ $route->formattedFare() }})</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="vehicle_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Unit Armada</label>
                    <select id="vehicle_id" name="vehicle_id" required class="w-full border border-slate-300 bg-white px-3.5 py-2 text-sm">
                        @foreach($vehicles as $vehicle)
                            <option value="{{ $vehicle->id }}" @selected(old('vehicle_id', $schedule->vehicle_id) == $vehicle->id)>{{ $vehicle->unit_code }} ({{ $vehicle->category }}, {{ $vehicle->seat_capacity }} kursi)</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="driver_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Pengemudi</label>
                    <select id="driver_id" name="driver_id" required class="w-full border border-slate-300 bg-white px-3.5 py-2 text-sm">
                        @foreach($drivers as $driver)
                            <option value="{{ $driver->id }}" @selected(old('driver_id', $schedule->driver_id) == $driver->id)>{{ $driver->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="departure_time" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Jam Berangkat</label>
                    <input id="departure_time" type="time" name="departure_time" value="{{ old('departure_time', $schedule->departure_time ? substr($schedule->departure_time, 0, 5) : '08:00') }}" required class="w-full border border-slate-300 px-3.5 py-2 text-sm font-mono">
                </div>
                <div>
                    <label for="arrival_time" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Estimasi Tiba</label>
                    <input id="arrival_time" type="time" name="arrival_time" value="{{ old('arrival_time', $schedule->arrival_time ? substr($schedule->arrival_time, 0, 5) : '08:30') }}" required class="w-full border border-slate-300 px-3.5 py-2 text-sm font-mono">
                </div>
                <div>
                    <label for="status" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Status</label>
                    <select id="status" name="status" required class="w-full border border-slate-300 bg-white px-3.5 py-2 text-sm">
                        @foreach(['scheduled' => 'Terjadwal', 'departed' => 'Dalam Perjalanan', 'arrived' => 'Tiba di Tujuan', 'cancelled' => 'Dibatalkan'] as $val => $lbl)
                            <option value="{{ $val }}" @selected(old('status', $schedule->status) === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            @if($schedule->exists)
                <div>
                    <label for="available_seats" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Sisa Kursi Tersedia</label>
                    <input id="available_seats" type="number" name="available_seats" value="{{ old('available_seats', $schedule->available_seats) }}" min="0" max="60" required class="w-full border border-slate-300 px-3.5 py-2 text-sm font-mono">
                </div>
            @endif

            <div>
                <label for="notes" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Catatan Operasional</label>
                <input id="notes" type="text" name="notes" value="{{ old('notes', $schedule->notes) }}" class="w-full border border-slate-300 px-3.5 py-2 text-sm">
            </div>

            <div class="pt-4 flex items-center gap-3">
                <button type="submit" class="px-6 py-2.5 text-sm font-medium bg-[#0F1B2D] text-white hover:bg-[#0F766E] cursor-pointer">
                    Simpan Jadwal
                </button>
                <a href="{{ route('admin.schedules.index') }}" class="px-5 py-2.5 text-sm border border-slate-300 text-slate-700 hover:bg-slate-100">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
