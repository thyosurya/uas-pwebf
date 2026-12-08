<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\ServiceReport;
use App\Models\Terminal;
use App\Models\TransitRoute;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicTransitController extends Controller
{
    public function home(): View
    {
        $today = Carbon::today()->toDateString();

        $stats = [
            'active_routes' => TransitRoute::where('is_active', true)->count(),
            'operating_vehicles' => Vehicle::where('status', 'operating')->count(),
            'active_terminals' => Terminal::where('is_active', true)->count(),
            'upcoming_schedules' => Schedule::whereDate('departure_date', '>=', $today)
                ->whereIn('status', ['scheduled', 'departed'])
                ->count(),
        ];

        $routes = TransitRoute::with(['originTerminal', 'destinationTerminal'])
            ->where('is_active', true)
            ->orderBy('code')
            ->get();

        $upcomingSchedules = Schedule::with(['transitRoute.originTerminal', 'transitRoute.destinationTerminal', 'vehicle', 'driver'])
            ->whereDate('departure_date', '>=', $today)
            ->whereIn('status', ['scheduled', 'departed'])
            ->orderBy('departure_date')
            ->orderBy('departure_time')
            ->limit(6)
            ->get();

        $vehicles = Vehicle::with('driver')
            ->orderBy('unit_code')
            ->get();

        $terminals = Terminal::where('is_active', true)
            ->orderBy('name')
            ->get();

        $schematicRoutes = $routes->map(fn (TransitRoute $route) => [
            'code' => $route->code,
            'name' => $route->name,
            'origin' => $route->originTerminal->name,
            'destination' => $route->destinationTerminal->name,
            'fare' => $route->fare,
            'formatted_fare' => $route->formattedFare(),
            'distance_km' => (string) $route->distance_km,
            'estimated_minutes' => $route->estimated_minutes,
            'category' => $route->vehicle_category,
            'corridor_color' => $route->corridor_color,
            'schedule_url' => route('schedules.public', [
                'origin_id' => $route->origin_terminal_id,
                'destination_id' => $route->destination_terminal_id,
            ]),
        ])->values();

        return view('public.home', compact('stats', 'routes', 'upcomingSchedules', 'vehicles', 'terminals', 'schematicRoutes'));
    }

    public function schedules(Request $request): View|JsonResponse
    {
        $query = Schedule::with(['transitRoute.originTerminal', 'transitRoute.destinationTerminal', 'vehicle', 'driver'])
            ->orderBy('departure_date')
            ->orderBy('departure_time');

        if ($request->filled('date')) {
            $query->whereDate('departure_date', $request->string('date'));
        } else {
            $query->whereDate('departure_date', '>=', Carbon::today()->toDateString());
        }

        if ($request->filled('origin_id')) {
            $originId = (int) $request->input('origin_id');
            $query->whereHas('transitRoute', fn ($q) => $q->where('origin_terminal_id', $originId));
        }

        if ($request->filled('destination_id')) {
            $destinationId = (int) $request->input('destination_id');
            $query->whereHas('transitRoute', fn ($q) => $q->where('destination_terminal_id', $destinationId));
        }

        if ($request->filled('category')) {
            $category = (string) $request->input('category');
            $query->whereHas('transitRoute', fn ($q) => $q->where('vehicle_category', $category));
        }

        if ($request->filled('q')) {
            $search = trim((string) $request->input('q'));
            $query->where(function ($q) use ($search) {
                $q->where('schedule_code', 'like', "%{$search}%")
                    ->orWhereHas('transitRoute', function ($rq) use ($search) {
                        $rq->where('name', 'like', "%{$search}%")
                            ->orWhere('code', 'like', "%{$search}%");
                    });
            });
        }

        $schedules = $query->get();

        if ($request->wantsJson()) {
            return response()->json([
                'count' => $schedules->count(),
                'schedules' => $schedules->map(fn (Schedule $item) => [
                    'id' => $item->id,
                    'schedule_code' => $item->schedule_code,
                    'route_code' => $item->transitRoute->code,
                    'route_name' => $item->transitRoute->name,
                    'origin' => $item->transitRoute->originTerminal->name,
                    'destination' => $item->transitRoute->destinationTerminal->name,
                    'category' => $item->transitRoute->vehicle_category,
                    'vehicle' => $item->vehicle->unit_code . ' (' . $item->vehicle->plate_number . ')',
                    'driver' => $item->driver->name,
                    'departure_date' => $item->departure_date->translatedFormat('d M Y'),
                    'departure_time' => substr($item->departure_time, 0, 5),
                    'arrival_time' => substr($item->arrival_time, 0, 5),
                    'fare' => $item->transitRoute->formattedFare(),
                    'available_seats' => $item->available_seats,
                    'status' => $item->status,
                    'status_label' => $item->statusLabel(),
                    'book_url' => route('bookings.create', $item),
                ]),
            ]);
        }

        $terminals = Terminal::where('is_active', true)->orderBy('name')->get();
        $categories = ['Angkot', 'Bentor Listrik', 'Mikrobus', 'Shuttle'];

        return view('public.schedules', compact('schedules', 'terminals', 'categories'));
    }

    public function routesDirectory(Request $request): View
    {
        $query = TransitRoute::with(['originTerminal', 'destinationTerminal'])
            ->where('is_active', true)
            ->orderBy('code');

        if ($request->filled('category')) {
            $query->where('vehicle_category', (string) $request->input('category'));
        }

        if ($request->filled('q')) {
            $search = trim((string) $request->input('q'));
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $routes = $query->get();
        $terminals = Terminal::where('is_active', true)->orderBy('name')->get();
        $categories = ['Angkot', 'Bentor Listrik', 'Mikrobus', 'Shuttle'];

        return view('public.routes', compact('routes', 'terminals', 'categories'));
    }

    public function reportPage(Request $request): View
    {
        $routes = TransitRoute::where('is_active', true)->orderBy('code')->get();
        $vehicles = Vehicle::orderBy('unit_code')->get();

        $trackedReport = null;
        if ($request->filled('ticket_number')) {
            $trackedReport = ServiceReport::with(['transitRoute', 'vehicle'])
                ->where('ticket_number', strtoupper(trim((string) $request->input('ticket_number'))))
                ->first();
        }

        return view('public.reports', compact('routes', 'vehicles', 'trackedReport'));
    }

    public function submitReport(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'reporter_name' => ['required', 'string', 'max:120'],
            'reporter_phone' => ['required', 'string', 'max:25'],
            'transit_route_id' => ['nullable', 'exists:transit_routes,id'],
            'vehicle_id' => ['nullable', 'exists:vehicles,id'],
            'category' => ['required', 'in:ketepatan_waktu,kondisi_armada,fasilitas_halte,pelayanan_pengemudi,lainnya'],
            'message' => ['required', 'string', 'min:10', 'max:1500'],
        ]);

        $ticketNumber = 'LPR-' . now()->format('ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));

        ServiceReport::create([
            'ticket_number' => $ticketNumber,
            'user_id' => $request->user()?->id,
            'reporter_name' => $validated['reporter_name'],
            'reporter_phone' => $validated['reporter_phone'],
            'transit_route_id' => $validated['transit_route_id'] ?: null,
            'vehicle_id' => $validated['vehicle_id'] ?: null,
            'category' => $validated['category'],
            'message' => $validated['message'],
            'status' => 'baru',
        ]);

        return redirect()
            ->route('reports.page', ['ticket_number' => $ticketNumber])
            ->with('success', "Laporan layanan berhasil dikirim dengan nomor tiket {$ticketNumber}.");
    }
}
