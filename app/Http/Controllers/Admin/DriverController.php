<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DriverController extends Controller
{
    public function index(): View
    {
        $drivers = Driver::withCount(['vehicles', 'schedules'])
            ->orderBy('name')
            ->get();

        return view('admin.drivers.index', compact('drivers'));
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

    public function destroy(Driver $driver): RedirectResponse
    {
        if ($driver->schedules()->exists()) {
            return back()->with('error', 'Pengemudi tidak dapat dihapus karena tercatat dalam riwayat jadwal.');
        }

        $driver->delete();

        return redirect()->route('admin.drivers.index')->with('success', 'Data pengemudi berhasil dihapus.');
    }
}
