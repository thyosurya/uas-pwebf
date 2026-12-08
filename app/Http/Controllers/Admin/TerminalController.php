<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Terminal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TerminalController extends Controller
{
    public function index(): View
    {
        $terminals = Terminal::withCount(['originRoutes', 'destinationRoutes'])
            ->orderBy('code')
            ->get();

        return view('admin.terminals.index', compact('terminals'));
    }

    public function create(): View
    {
        return view('admin.terminals.form', ['terminal' => new Terminal(['is_active' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:terminals,code'],
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', 'in:terminal,halte,pelabuhan,kampus'],
            'district' => ['required', 'string', 'max:80'],
            'address' => ['required', 'string', 'max:255'],
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['is_active'] = $request->boolean('is_active');

        Terminal::create($validated);

        return redirect()->route('admin.terminals.index')->with('success', 'Terminal atau halte baru berhasil ditambahkan.');
    }

    public function edit(Terminal $terminal): View
    {
        return view('admin.terminals.form', compact('terminal'));
    }

    public function update(Request $request, Terminal $terminal): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:terminals,code,' . $terminal->id],
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', 'in:terminal,halte,pelabuhan,kampus'],
            'district' => ['required', 'string', 'max:80'],
            'address' => ['required', 'string', 'max:255'],
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['is_active'] = $request->boolean('is_active');

        $terminal->update($validated);

        return redirect()->route('admin.terminals.index')->with('success', 'Data terminal atau halte berhasil diperbarui.');
    }

    public function destroy(Terminal $terminal): RedirectResponse
    {
        if ($terminal->originRoutes()->exists() || $terminal->destinationRoutes()->exists()) {
            return back()->with('error', 'Terminal tidak dapat dihapus karena masih digunakan oleh data rute aktif.');
        }

        $terminal->delete();

        return redirect()->route('admin.terminals.index')->with('success', 'Data terminal berhasil dihapus.');
    }
}
