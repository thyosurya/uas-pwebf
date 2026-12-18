<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\Schedule;
use App\Models\TransitRoute;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $query = Schedule::with(['transitRoute.originTerminal', 'transitRoute.destinationTerminal', 'vehicle', 'driver'])
            ->withCount('bookings');

        if ($request->filled('date')) {
            $query->whereDate('departure_date', $request->string('date'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('departure_date', '>=', $request->string('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('departure_date', '<=', $request->string('date_to'));
        }

        if ($request->filled('transit_route_id')) {
            $query->where('transit_route_id', (int) $request->input('transit_route_id'));
        }

        if ($request->filled('vehicle_id')) {
            $query->where('vehicle_id', (int) $request->input('vehicle_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', (string) $request->input('status'));
        }

        if ($request->filled('q')) {
            $search = trim((string) $request->input('q'));
            $query->where(function ($q) use ($search) {
                $q->where('schedule_code', 'like', "%{$search}%")
                    ->orWhereHas('transitRoute', fn ($rq) => $rq->where('code', 'like', "%{$search}%")->orWhere('name', 'like', "%{$search}%"))
                    ->orWhereHas('vehicle', fn ($vq) => $vq->where('unit_code', 'like', "%{$search}%")->orWhere('plate_number', 'like', "%{$search}%"))
                    ->orWhereHas('driver', fn ($dq) => $dq->where('name', 'like', "%{$search}%"));
            });
        }

        $sort = (string) $request->input('sort', 'date_desc');
        match ($sort) {
            'date_asc' => $query->orderBy('departure_date')->orderBy('departure_time'),
            'seats_asc' => $query->orderBy('available_seats')->orderByDesc('departure_date'),
            default => $query->orderByDesc('departure_date')->orderBy('departure_time'),
        };

        $schedules = $query->paginate(10)->withQueryString();
        $routes = TransitRoute::orderBy('code')->get();
        $vehicles = Vehicle::orderBy('unit_code')->get();

        $summary = [
            'total' => Schedule::count(),
            'scheduled' => Schedule::where('status', 'scheduled')->count(),
            'departed' => Schedule::where('status', 'departed')->count(),
            'arrived' => Schedule::where('status', 'arrived')->count(),
        ];

        return view('admin.schedules.index', compact('schedules', 'routes', 'vehicles', 'summary'));
    }

    public function create(): View
    {
        $routes = TransitRoute::where('is_active', true)->orderBy('code')->get();
        $vehicles = Vehicle::where('status', 'operating')->orderBy('unit_code')->get();
        $drivers = Driver::where('status', 'aktif')->orderBy('name')->get();
        $schedule = new Schedule([
            'departure_date' => now()->toDateString(),
            'status' => 'scheduled',
        ]);

        return view('admin.schedules.form', compact('schedule', 'routes', 'vehicles', 'drivers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'schedule_code' => ['required', 'string', 'max:30', 'unique:schedules,schedule_code'],
            'transit_route_id' => ['required', 'exists:transit_routes,id'],
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'driver_id' => ['required', 'exists:drivers,id'],
            'departure_date' => ['required', 'date'],
            'departure_time' => ['required', 'date_format:H:i'],
            'arrival_time' => ['required', 'date_format:H:i', 'after:departure_time'],
            'status' => ['required', 'in:scheduled,departed,arrived,cancelled'],
            'notes' => ['nullable', 'string', 'max:255'],
        ], [
            'arrival_time.after' => 'Estimasi jam tiba harus lebih akhir dari jam berangkat.',
        ]);

        $this->ensureNoScheduleConflict($validated);

        $vehicle = Vehicle::findOrFail($validated['vehicle_id']);
        $validated['schedule_code'] = strtoupper(trim($validated['schedule_code']));
        $validated['departure_time'] .= ':00';
        $validated['arrival_time'] .= ':00';
        $validated['available_seats'] = $vehicle->seat_capacity;

        Schedule::create($validated);

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal keberangkatan baru berhasil dibuat.');
    }

    public function edit(Schedule $schedule): View
    {
        $routes = TransitRoute::orderBy('code')->get();
        $vehicles = Vehicle::orderBy('unit_code')->get();
        $drivers = Driver::orderBy('name')->get();

        return view('admin.schedules.form', compact('schedule', 'routes', 'vehicles', 'drivers'));
    }

    public function update(Request $request, Schedule $schedule): RedirectResponse
    {
        $validated = $request->validate([
            'schedule_code' => ['required', 'string', 'max:30', 'unique:schedules,schedule_code,' . $schedule->id],
            'transit_route_id' => ['required', 'exists:transit_routes,id'],
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'driver_id' => ['required', 'exists:drivers,id'],
            'departure_date' => ['required', 'date'],
            'departure_time' => ['required', 'date_format:H:i'],
            'arrival_time' => ['required', 'date_format:H:i', 'after:departure_time'],
            'available_seats' => ['required', 'integer', 'min:0', 'max:60'],
            'status' => ['required', 'in:scheduled,departed,arrived,cancelled'],
            'notes' => ['nullable', 'string', 'max:255'],
        ], [
            'arrival_time.after' => 'Estimasi jam tiba harus lebih akhir dari jam berangkat.',
        ]);

        $this->ensureNoScheduleConflict($validated, $schedule->id);

        $validated['schedule_code'] = strtoupper(trim($validated['schedule_code']));
        $validated['departure_time'] .= ':00';
        $validated['arrival_time'] .= ':00';
        $schedule->update($validated);

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal keberangkatan berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Schedule $schedule): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:scheduled,departed,arrived,cancelled'],
        ]);

        $schedule->update(['status' => $validated['status']]);

        return back()->with('success', "Status jadwal {$schedule->schedule_code} berhasil diperbarui.");
    }

    public function duplicateNextDay(Schedule $schedule): RedirectResponse
    {
        $nextDate = $schedule->departure_date->copy()->addDay()->toDateString();
        $depShort = substr($schedule->departure_time, 0, 5);
        $arrShort = substr($schedule->arrival_time, 0, 5);

        $payload = [
            'transit_route_id' => $schedule->transit_route_id,
            'vehicle_id' => $schedule->vehicle_id,
            'driver_id' => $schedule->driver_id,
            'departure_date' => $nextDate,
            'departure_time' => $depShort,
            'arrival_time' => $arrShort,
            'status' => 'scheduled',
        ];

        try {
            $this->ensureNoScheduleConflict($payload);
        } catch (ValidationException $e) {
            return back()->with('error', collect($e->errors())->flatten()->first() ?? 'Gagal menduplikasi jadwal karena bentrok waktu.');
        }

        $newCode = 'JDW-' . now()->format('md') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
        $vehicle = Vehicle::findOrFail($schedule->vehicle_id);

        Schedule::create([
            'schedule_code' => $newCode,
            'transit_route_id' => $schedule->transit_route_id,
            'vehicle_id' => $schedule->vehicle_id,
            'driver_id' => $schedule->driver_id,
            'departure_date' => $nextDate,
            'departure_time' => $schedule->departure_time,
            'arrival_time' => $schedule->arrival_time,
            'available_seats' => $vehicle->seat_capacity,
            'status' => 'scheduled',
            'notes' => $schedule->notes,
        ]);

        return back()->with('success', "Jadwal {$schedule->schedule_code} berhasil diduplikasi ke tanggal {$nextDate} dengan kode {$newCode}.");
    }

    public function destroy(Schedule $schedule): RedirectResponse
    {
        if ($schedule->bookings()->where('payment_status', '!=', 'cancelled')->exists()) {
            return back()->with('error', 'Jadwal tidak dapat dihapus karena masih memiliki pemesanan aktif.');
        }

        $schedule->delete();

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal keberangkatan berhasil dihapus.');
    }

    private function ensureNoScheduleConflict(array $validated, ?int $ignoreScheduleId = null): void
    {
        if ($validated['status'] === 'cancelled') {
            return;
        }

        $depTime = $validated['departure_time'] . ':00';
        $arrTime = $validated['arrival_time'] . ':00';

        $baseQuery = Schedule::whereDate('departure_date', $validated['departure_date'])
            ->where('status', '!=', 'cancelled')
            ->when($ignoreScheduleId, fn ($q) => $q->where('id', '!=', $ignoreScheduleId))
            ->where(function ($q) use ($depTime, $arrTime) {
                $q->where('departure_time', '<', $arrTime)
                    ->where('arrival_time', '>', $depTime);
            });

        $vehicleConflict = (clone $baseQuery)
            ->where('vehicle_id', $validated['vehicle_id'])
            ->first();

        if ($vehicleConflict) {
            throw ValidationException::withMessages([
                'vehicle_id' => "Unit armada sudah terjadwal pada rentang waktu yang beririsan ({$vehicleConflict->schedule_code}: " . substr($vehicleConflict->departure_time, 0, 5) . '–' . substr($vehicleConflict->arrival_time, 0, 5) . ').',
            ]);
        }

        $driverConflict = (clone $baseQuery)
            ->where('driver_id', $validated['driver_id'])
            ->first();

        if ($driverConflict) {
            throw ValidationException::withMessages([
                'driver_id' => "Pengemudi sudah bertugas pada jadwal lain yang beririsan ({$driverConflict->schedule_code}: " . substr($driverConflict->departure_time, 0, 5) . '–' . substr($driverConflict->arrival_time, 0, 5) . ').',
            ]);
        }
    }
}
