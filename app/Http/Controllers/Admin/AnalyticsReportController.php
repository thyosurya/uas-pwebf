<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Schedule;
use App\Models\ServiceReport;
use App\Models\TransitRoute;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AnalyticsReportController extends Controller
{
    public function index(Request $request): View
    {
        [$startDate, $endDate] = $this->resolveDateRange($request);
        $routeId = $request->filled('transit_route_id') ? (int) $request->input('transit_route_id') : null;
        $category = $request->filled('category') ? (string) $request->input('category') : null;

        $data = $this->buildRecapData($startDate, $endDate, $routeId, $category);
        $allRoutes = TransitRoute::orderBy('code')->get();

        return view('admin.analytics.index', array_merge($data, [
            'startDate' => $startDate->toDateString(),
            'endDate' => $endDate->toDateString(),
            'selectedRouteId' => $routeId,
            'selectedCategory' => $category,
            'allRoutes' => $allRoutes,
        ]));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        [$startDate, $endDate] = $this->resolveDateRange($request);
        $routeId = $request->filled('transit_route_id') ? (int) $request->input('transit_route_id') : null;
        $category = $request->filled('category') ? (string) $request->input('category') : null;
        $data = $this->buildRecapData($startDate, $endDate, $routeId, $category);

        $filename = 'rekap-transloka-' . $startDate->format('Ymd') . '-' . $endDate->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($data, $startDate, $endDate) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM for Microsoft Excel compatibility on Windows
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ['LAPORAN REKAP OPERASIONAL TRANSLOKA']);
            fputcsv($out, ['Periode', $startDate->format('d/m/Y') . ' - ' . $endDate->format('d/m/Y')]);
            fputcsv($out, ['Total Transaksi Lunas', $data['summary']['paid_transactions']]);
            fputcsv($out, ['Total Pendapatan Lunas (Rp)', $data['summary']['paid_revenue']]);
            fputcsv($out, ['Total Kursi Terjual', $data['summary']['sold_seats']]);
            fputcsv($out, ['Jadwal Tiba di Tujuan', $data['summary']['arrived_schedules']]);
            fputcsv($out, ['Laporan Layanan Selesai', $data['summary']['resolved_reports']]);
            fputcsv($out, []);

            fputcsv($out, ['REKAP PER METODE PEMBAYARAN (LUNAS)']);
            fputcsv($out, ['Metode Pembayaran', 'Jumlah Transaksi', 'Total Pendapatan (Rp)']);
            foreach ($data['paymentMethodRecap'] as $pm) {
                fputcsv($out, [$pm['label'], $pm['count'], $pm['paid_revenue']]);
            }
            fputcsv($out, []);

            fputcsv($out, ['REKAP PER KORIDOR']);
            fputcsv($out, ['Kode Rute', 'Nama Koridor', 'Kategori', 'Jumlah Jadwal', 'Kursi Terjual', 'Pendapatan Lunas (Rp)']);
            foreach ($data['routeRecap'] as $row) {
                fputcsv($out, [
                    $row['code'],
                    $row['name'],
                    $row['category'],
                    $row['schedule_count'],
                    $row['sold_seats'],
                    $row['paid_revenue'],
                ]);
            }

            fputcsv($out, []);
            fputcsv($out, ['DAFTAR TRANSAKSI PEMESANAN']);
            fputcsv($out, ['Kode Tiket', 'Tanggal Berangkat', 'Koridor', 'Nama Penumpang', 'Metode Bayar', 'Kursi', 'Total Tarif (Rp)', 'Status Bayar']);
            foreach ($data['bookings'] as $booking) {
                fputcsv($out, [
                    $booking->booking_code,
                    $booking->schedule->departure_date->format('Y-m-d'),
                    $booking->schedule->transitRoute->code,
                    $booking->passenger_name,
                    $booking->paymentMethodLabel(),
                    $booking->seat_count,
                    $booking->total_fare,
                    $booking->paymentStatusLabel(),
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function resolveDateRange(Request $request): array
    {
        $start = $request->filled('start_date')
            ? Carbon::parse($request->string('start_date'))->startOfDay()
            : Carbon::now()->startOfMonth();

        $end = $request->filled('end_date')
            ? Carbon::parse($request->string('end_date'))->endOfDay()
            : Carbon::now()->endOfMonth();

        if ($end->lt($start)) {
            [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
        }

        return [$start, $end];
    }

    private function buildRecapData(Carbon $startDate, Carbon $endDate, ?int $routeId = null, ?string $category = null): array
    {
        $routesQuery = TransitRoute::orderBy('code');
        if ($routeId) {
            $routesQuery->where('id', $routeId);
        }
        if ($category) {
            $routesQuery->where('vehicle_category', $category);
        }
        $routes = $routesQuery->get();
        $filteredRouteIds = $routes->pluck('id');

        $schedulesInRange = Schedule::whereBetween('departure_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->whereIn('transit_route_id', $filteredRouteIds)
            ->get();

        $scheduleIds = $schedulesInRange->pluck('id');

        $bookings = Booking::with(['schedule.transitRoute'])
            ->whereIn('schedule_id', $scheduleIds)
            ->latest()
            ->get();

        $paidBookings = $bookings->where('payment_status', 'paid');
        $activeBookings = $bookings->where('payment_status', '!=', 'cancelled');

        $summary = [
            'paid_transactions' => $paidBookings->count(),
            'paid_revenue' => (int) $paidBookings->sum('total_fare'),
            'sold_seats' => (int) $activeBookings->sum('seat_count'),
            'arrived_schedules' => $schedulesInRange->where('status', 'arrived')->count(),
            'total_schedules' => $schedulesInRange->count(),
            'resolved_reports' => ServiceReport::whereBetween('created_at', [$startDate, $endDate])
                ->when($routeId, fn ($q) => $q->where('transit_route_id', $routeId))
                ->where('status', 'selesai')
                ->count(),
        ];

        $routeRecap = $routes->map(function (TransitRoute $route) use ($schedulesInRange, $bookings) {
            $routeSchedules = $schedulesInRange->where('transit_route_id', $route->id);
            $rScheduleIds = $routeSchedules->pluck('id');
            $routeBookings = $bookings->whereIn('schedule_id', $rScheduleIds);

            return [
                'code' => $route->code,
                'name' => $route->name,
                'category' => $route->vehicle_category,
                'schedule_count' => $routeSchedules->count(),
                'sold_seats' => (int) $routeBookings->where('payment_status', '!=', 'cancelled')->sum('seat_count'),
                'paid_revenue' => (int) $routeBookings->where('payment_status', 'paid')->sum('total_fare'),
            ];
        });

        $categoryRecap = $routeRecap->groupBy('category')->map(function ($items, $cat) {
            return [
                'category' => $cat,
                'schedule_count' => $items->sum('schedule_count'),
                'sold_seats' => $items->sum('sold_seats'),
                'paid_revenue' => $items->sum('paid_revenue'),
            ];
        })->values();

        $paymentLabels = [
            'qris' => 'QRIS Loket Digital',
            'transfer' => 'Transfer Bank Lokal',
            'tunai' => 'Tunai di Terminal',
        ];

        $paymentMethodRecap = collect($paymentLabels)->map(function ($label, $method) use ($paidBookings) {
            $items = $paidBookings->where('payment_method', $method);

            return [
                'method' => $method,
                'label' => $label,
                'count' => $items->count(),
                'paid_revenue' => (int) $items->sum('total_fare'),
            ];
        })->values();

        return compact('summary', 'routeRecap', 'categoryRecap', 'paymentMethodRecap', 'bookings');
    }
}
