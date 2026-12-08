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
            ->withCount('bookings')
            ->orderByDesc('departure_date')
            ->orderBy('departure_time');

        if ($request->filled('date')) {
            $query->whereDate('departure_date', $request->string('date'));
        }

        if ($request->filled('status')) {
            $query->where('status', (string) $request->input('status'));
        }

        if ($request->filled('q')) {
            $search = trim((string) $request->input('q'));
            $query->where(function ($q) use ($search) {
                $q->where('schedule_code', 'like', "%{$search}%")
                    ->orWhereHas('transitRoute', fn ($rq) => $rq->where('code', 'like', "%{$search}%")->orWhere('name', 'like', "%{$search}%"))
                    ->orWhereHas('vehicle', fn ($vq) => $vq->where('unit_code', 'like', "%{$search}%")->orWhere('plate_number', 'like', "%{$search}%"));
            });
        }

        $schedules = $query->get();

        return view('admin.schedules.index', compact('schedules'));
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
