<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Driver;
use App\Models\Schedule;
use App\Models\ServiceReport;
use App\Models\Terminal;
use App\Models\TransitRoute;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today()->toDateString();

        $metrics = [
            'terminals_count' => Terminal::where('is_active', true)->count(),
            'routes_count' => TransitRoute::where('is_active', true)->count(),
            'vehicles_operating' => Vehicle::where('status', 'operating')->count(),
            'vehicles_total' => Vehicle::count(),
            'drivers_active' => Driver::where('status', 'aktif')->count(),
            'today_schedules' => Schedule::whereDate('departure_date', $today)->count(),
            'paid_revenue' => (int) Booking::where('payment_status', 'paid')->sum('total_fare'),
            'booked_seats_total' => (int) Booking::where('payment_status', '!=', 'cancelled')->sum('seat_count'),
            'open_reports' => ServiceReport::whereIn('status', ['baru', 'diproses'])->count(),
        ];

        // Compute clean route occupancy directly via bookings sum per route
        $routeSummaries = TransitRoute::where('is_active', true)
            ->orderBy('code')
            ->get()
            ->map(function (TransitRoute $route) {
                $schedules = Schedule::with('vehicle')
                    ->where('transit_route_id', $route->id)
                    ->where('status', '!=', 'cancelled')
                    ->get();

                $totalCapacity = $schedules->sum(fn ($s) => $s->vehicle?->seat_capacity ?? 0);
                $bookedSeats = (int) Booking::whereIn('schedule_id', $schedules->pluck('id'))
                    ->where('payment_status', '!=', 'cancelled')
                    ->sum('seat_count');

                $occupancyPct = $totalCapacity > 0 ? round(($bookedSeats / $totalCapacity) * 100) : 0;

                return [
                    'code' => $route->code,
                    'name' => $route->name,
                    'corridor_color' => $route->corridor_color,
                    'schedule_count' => $schedules->count(),
                    'booked_seats' => $bookedSeats,
                    'total_capacity' => $totalCapacity,
                    'occupancy_pct' => min(100, (int) $occupancyPct),
                ];
            });

        $upcomingSchedules = Schedule::with(['transitRoute', 'vehicle', 'driver'])
            ->whereDate('departure_date', '>=', $today)
            ->orderBy('departure_date')
            ->orderBy('departure_time')
            ->limit(6)
            ->get();

        $recentBookings = Booking::with('schedule.transitRoute')
            ->latest()
            ->limit(6)
            ->get();

        $recentReports = ServiceReport::with(['transitRoute', 'vehicle'])
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'metrics',
            'routeSummaries',
            'upcomingSchedules',
            'recentBookings',
            'recentReports'
        ));
    }
}
