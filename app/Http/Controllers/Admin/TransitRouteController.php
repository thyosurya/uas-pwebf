<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Terminal;
use App\Models\TransitRoute;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransitRouteController extends Controller
{
    public function index(Request $request): View
    {
        $query = TransitRoute::with(['originTerminal', 'destinationTerminal'])
            ->withCount('schedules');

        if ($request->filled('q')) {
            $search = trim((string) $request->input('q'));
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('vehicle_category', (string) $request->input('category'));
        }

        if ($request->filled('origin_terminal_id')) {
            $query->where('origin_terminal_id', (int) $request->input('origin_terminal_id'));
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->input('status') === 'active');
        }

        $sort = (string) $request->input('sort', 'code');
        match ($sort) {
            'fare_asc' => $query->orderBy('fare'),
            'fare_desc' => $query->orderByDesc('fare'),
            'distance_desc' => $query->orderByDesc('distance_km'),
            default => $query->orderBy('code'),
        };

        $routes = $query->paginate(10)->withQueryString();
        $terminals = Terminal::orderBy('name')->get();

        $summary = [
            'total' => TransitRoute::count(),
            'active' => TransitRoute::where('is_active', true)->count(),
            'avg_fare' => (int) round((float) TransitRoute::avg('fare')),
            'filtered' => $routes->total(),
        ];

        return view('admin.routes.index', compact('routes', 'terminals', 'summary'));
    }

    public function create(): View
    {
        $terminals = Terminal::orderBy('name')->get();
        $route = new TransitRoute([
            'is_active' => true,
            'corridor_color' => '#0F766E',
            'estimated_minutes' => 25,
            'fare' => 5000,
        ]);

        return view('admin.routes.form', compact('route', 'terminals'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateRoute($request);
        TransitRoute::create($validated);

        return redirect()->route('admin.routes.index')->with('success', 'Rute transportasi baru berhasil disimpan.');
    }

    public function edit(TransitRoute $route): View
    {
        $terminals = Terminal::orderBy('name')->get();

        return view('admin.routes.form', compact('route', 'terminals'));
    }

    public function update(Request $request, TransitRoute $route): RedirectResponse
    {
        $validated = $this->validateRoute($request, $route->id);
        $route->update($validated);

        return redirect()->route('admin.routes.index')->with('success', 'Data rute transportasi berhasil diperbarui.');
    }

    public function toggleStatus(TransitRoute $route): RedirectResponse
    {
        $route->update(['is_active' => ! $route->is_active]);
        $label = $route->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Koridor {$route->code} berhasil {$label}.");
    }

    public function destroy(TransitRoute $route): RedirectResponse
    {
        if ($route->schedules()->exists()) {
            return back()->with('error', 'Rute tidak dapat dihapus karena masih memiliki jadwal keberangkatan.');
        }

        $route->delete();

        return redirect()->route('admin.routes.index')->with('success', 'Data rute transportasi berhasil dihapus.');
    }

    private function validateRoute(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:transit_routes,code,' . ($ignoreId ?? 'NULL')],
            'name' => ['required', 'string', 'max:150'],
            'origin_terminal_id' => ['required', 'exists:terminals,id'],
            'destination_terminal_id' => ['required', 'exists:terminals,id', 'different:origin_terminal_id'],
            'stops_text' => ['nullable', 'string', 'max:1000'],
            'distance_km' => ['required', 'numeric', 'min:0.5', 'max:500'],
            'estimated_minutes' => ['required', 'integer', 'min:5', 'max:600'],
            'fare' => ['required', 'integer', 'min:1000', 'max:500000'],
            'vehicle_category' => ['required', 'in:Angkot,Bentor Listrik,Mikrobus,Shuttle'],
            'corridor_color' => ['required', 'string', 'max:20'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $stops = collect(explode(',', (string) ($validated['stops_text'] ?? '')))
            ->map(fn ($stop) => trim($stop))
            ->filter()
            ->values()
            ->all();

        unset($validated['stops_text']);
        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['stops'] = $stops;
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
