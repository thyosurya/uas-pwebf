<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceReportController extends Controller
{
    public function index(): View
    {
        $reports = ServiceReport::with(['transitRoute', 'vehicle'])
            ->latest()
            ->get();

        return view('admin.reports.index', compact('reports'));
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
}
