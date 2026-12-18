<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Terminal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TerminalController extends Controller
{
    public function index(Request $request): View
    {
        $query = Terminal::withCount(['originRoutes', 'destinationRoutes']);

        if ($request->filled('q')) {
            $search = trim((string) $request->input('q'));
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('district', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', (string) $request->input('type'));
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->input('status') === 'active');
        }

        $sort = (string) $request->input('sort', 'code');
        match ($sort) {
            'name' => $query->orderBy('name'),
            'district' => $query->orderBy('district')->orderBy('name'),
            'newest' => $query->latest(),
            default => $query->orderBy('code'),
        };

        $terminals = $query->paginate(10)->withQueryString();

        $summary = [
            'total' => Terminal::count(),
            'active' => Terminal::where('is_active', true)->count(),
            'inactive' => Terminal::where('is_active', false)->count(),
            'filtered' => $terminals->total(),
        ];

        return view('admin.terminals.index', compact('terminals', 'summary'));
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

    public function toggleStatus(Terminal $terminal): RedirectResponse
    {
        $terminal->update(['is_active' => ! $terminal->is_active]);
        $label = $terminal->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Terminal {$terminal->code} berhasil {$label}.");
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
