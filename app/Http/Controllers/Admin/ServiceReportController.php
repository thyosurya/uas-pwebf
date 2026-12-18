<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceReport;
use App\Models\TransitRoute;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceReportController extends Controller
{
    public function index(Request $request): View
    {
        $query = ServiceReport::with(['transitRoute', 'vehicle']);

        if ($request->filled('q')) {
            $search = trim((string) $request->input('q'));
            $query->where(function ($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                    ->orWhere('reporter_name', 'like', "%{$search}%")
                    ->orWhere('reporter_phone', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', (string) $request->input('status'));
        }

        if ($request->filled('category')) {
            $query->where('category', (string) $request->input('category'));
        }

        if ($request->filled('transit_route_id')) {
            $query->where('transit_route_id', (int) $request->input('transit_route_id'));
        }

        $reports = $query->latest()->paginate(8)->withQueryString();
        $routes = TransitRoute::orderBy('code')->get();

        $summary = [
            'total' => ServiceReport::count(),
            'baru' => ServiceReport::where('status', 'baru')->count(),
            'diproses' => ServiceReport::where('status', 'diproses')->count(),
            'selesai' => ServiceReport::where('status', 'selesai')->count(),
        ];

        return view('admin.reports.index', compact('reports', 'routes', 'summary'));
    }

    public function update(Request $request, ServiceReport $report): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:baru,diproses,selesai'],
            'operator_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $report->update($validated);

        return back()->with('success', "Status laporan {$report->ticket_number} berhasil diperbarui.");
    }

    public function destroy(ServiceReport $report): RedirectResponse
    {
        $ticket = $report->ticket_number;
        $report->delete();

        return back()->with('success', "Laporan {$ticket} berhasil dihapus dari antrean.");
    }
}
