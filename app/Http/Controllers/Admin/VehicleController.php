<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function index(Request $request): View
    {
        $query = Vehicle::with('driver')
            ->withCount('schedules');

        if ($request->filled('q')) {
            $search = trim((string) $request->input('q'));
            $query->where(function ($q) use ($search) {
                $q->where('unit_code', 'like', "%{$search}%")
                    ->orWhere('plate_number', 'like', "%{$search}%")
                    ->orWhere('brand_model', 'like', "%{$search}%")
                    ->orWhereHas('driver', fn ($dq) => $dq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('category')) {
            $query->where('category', (string) $request->input('category'));
        }

        if ($request->filled('status')) {
            $query->where('status', (string) $request->input('status'));
        }

        if ($request->input('driver_state') === 'assigned') {
            $query->whereNotNull('driver_id');
        } elseif ($request->input('driver_state') === 'unassigned') {
            $query->whereNull('driver_id');
        }

        $sort = (string) $request->input('sort', 'unit_code');
        match ($sort) {
            'capacity_desc' => $query->orderByDesc('seat_capacity'),
            'year_desc' => $query->orderByDesc('manufacture_year'),
            default => $query->orderBy('unit_code'),
        };

        $vehicles = $query->paginate(10)->withQueryString();

        $summary = [
            'total' => Vehicle::count(),
            'operating' => Vehicle::where('status', 'operating')->count(),
            'maintenance' => Vehicle::where('status', 'maintenance')->count(),
            'total_capacity' => (int) Vehicle::where('status', 'operating')->sum('seat_capacity'),
        ];

        return view('admin.vehicles.index', compact('vehicles', 'summary'));
    }

    public function create(): View
    {
        $drivers = Driver::orderBy('name')->get();
        $vehicle = new Vehicle([
            'status' => 'operating',
            'seat_capacity' => 11,
            'manufacture_year' => 2024,
        ]);

        return view('admin.vehicles.form', compact('vehicle', 'drivers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'unit_code' => ['required', 'string', 'max:20', 'unique:vehicles,unit_code'],
            'plate_number' => ['required', 'string', 'max:25', 'unique:vehicles,plate_number'],
            'category' => ['required', 'in:Angkot,Bentor Listrik,Mikrobus,Shuttle'],
            'brand_model' => ['required', 'string', 'max:100'],
            'seat_capacity' => ['required', 'integer', 'min:1', 'max:60'],
            'manufacture_year' => ['required', 'integer', 'min:2000', 'max:2030'],
            'driver_id' => ['nullable', 'exists:drivers,id'],
            'status' => ['required', 'in:operating,maintenance,inactive'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $validated['unit_code'] = strtoupper(trim($validated['unit_code']));
        $validated['plate_number'] = strtoupper(trim($validated['plate_number']));

        Vehicle::create($validated);

        return redirect()->route('admin.vehicles.index')->with('success', 'Unit armada baru berhasil ditambahkan.');
    }

    public function edit(Vehicle $vehicle): View
    {
        $drivers = Driver::orderBy('name')->get();

        return view('admin.vehicles.form', compact('vehicle', 'drivers'));
    }

    public function update(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $validated = $request->validate([
            'unit_code' => ['required', 'string', 'max:20', 'unique:vehicles,unit_code,' . $vehicle->id],
            'plate_number' => ['required', 'string', 'max:25', 'unique:vehicles,plate_number,' . $vehicle->id],
            'category' => ['required', 'in:Angkot,Bentor Listrik,Mikrobus,Shuttle'],
            'brand_model' => ['required', 'string', 'max:100'],
            'seat_capacity' => ['required', 'integer', 'min:1', 'max:60'],
            'manufacture_year' => ['required', 'integer', 'min:2000', 'max:2030'],
            'driver_id' => ['nullable', 'exists:drivers,id'],
            'status' => ['required', 'in:operating,maintenance,inactive'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $validated['unit_code'] = strtoupper(trim($validated['unit_code']));
        $validated['plate_number'] = strtoupper(trim($validated['plate_number']));

        $vehicle->update($validated);

        return redirect()->route('admin.vehicles.index')->with('success', 'Data armada berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:operating,maintenance,inactive'],
        ]);

        $vehicle->update(['status' => $validated['status']]);

        return back()->with('success', "Status unit {$vehicle->unit_code} diperbarui menjadi {$vehicle->statusLabel()}.");
    }

    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        if ($vehicle->schedules()->exists()) {
            return back()->with('error', 'Armada tidak dapat dihapus karena sudah terikat dengan jadwal keberangkatan.');
        }

        $vehicle->delete();

        return redirect()->route('admin.vehicles.index')->with('success', 'Data armada berhasil dihapus.');
    }
}
