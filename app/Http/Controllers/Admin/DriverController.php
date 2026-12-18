<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DriverController extends Controller
{
    public function index(Request $request): View
    {
        $query = Driver::withCount(['vehicles', 'schedules']);

        if ($request->filled('q')) {
            $search = trim((string) $request->input('q'));
            $query->where(function ($q) use ($search) {
                $q->where('license_number', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', (string) $request->input('status'));
        }

        $sort = (string) $request->input('sort', 'name');
        match ($sort) {
            'joined_desc' => $query->orderByDesc('joined_at'),
            'schedules_desc' => $query->orderByDesc('schedules_count')->orderBy('name'),
            default => $query->orderBy('name'),
        };

        $drivers = $query->paginate(10)->withQueryString();

        $summary = [
            'total' => Driver::count(),
            'aktif' => Driver::where('status', 'aktif')->count(),
            'cuti' => Driver::where('status', 'cuti')->count(),
            'nonaktif' => Driver::where('status', 'nonaktif')->count(),
        ];

        return view('admin.drivers.index', compact('drivers', 'summary'));
    }

    public function create(): View
    {
        return view('admin.drivers.form', ['driver' => new Driver(['status' => 'aktif'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'license_number' => ['required', 'string', 'max:40', 'unique:drivers,license_number'],
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:25'],
            'address' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:aktif,cuti,nonaktif'],
            'joined_at' => ['nullable', 'date'],
        ]);

        Driver::create($validated);

        return redirect()->route('admin.drivers.index')->with('success', 'Data pengemudi baru berhasil ditambahkan.');
    }

    public function edit(Driver $driver): View
    {
        return view('admin.drivers.form', compact('driver'));
    }

    public function update(Request $request, Driver $driver): RedirectResponse
    {
        $validated = $request->validate([
            'license_number' => ['required', 'string', 'max:40', 'unique:drivers,license_number,' . $driver->id],
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:25'],
            'address' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:aktif,cuti,nonaktif'],
            'joined_at' => ['nullable', 'date'],
        ]);

        $driver->update($validated);

        return redirect()->route('admin.drivers.index')->with('success', 'Data pengemudi berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Driver $driver): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:aktif,cuti,nonaktif'],
        ]);

        $driver->update(['status' => $validated['status']]);

        return back()->with('success', "Status pengemudi {$driver->name} diperbarui menjadi {$driver->status}.");
    }

    public function destroy(Driver $driver): RedirectResponse
    {
        if ($driver->schedules()->exists()) {
            return back()->with('error', 'Pengemudi tidak dapat dihapus karena tercatat dalam riwayat jadwal.');
        }

        $driver->delete();

        return redirect()->route('admin.drivers.index')->with('success', 'Data pengemudi berhasil dihapus.');
    }
}
