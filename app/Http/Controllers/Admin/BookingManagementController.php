<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Schedule;
use App\Models\TransitRoute;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BookingManagementController extends Controller
{
    public function index(Request $request): View
    {
        $query = $this->filteredQuery($request);

        $filteredSummary = [
            'count' => (clone $query)->count(),
            'seats' => (int) (clone $query)->where('payment_status', '!=', 'cancelled')->sum('seat_count'),
            'paid_total' => (int) (clone $query)->where('payment_status', 'paid')->sum('total_fare'),
            'pending_count' => (clone $query)->where('payment_status', 'pending')->count(),
        ];

        $bookings = $query->paginate(12)->withQueryString();
        $routes = TransitRoute::orderBy('code')->get();

        return view('admin.bookings.index', compact('bookings', 'routes', 'filteredSummary'));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $bookings = $this->filteredQuery($request)->get();
        $filename = 'daftar-pemesanan-transloka-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($bookings) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'Kode Tiket',
                'Tanggal Berangkat',
                'Jam Berangkat',
                'Kode Koridor',
                'Nama Penumpang',
                'Nomor Telepon',
                'Titik Naik',
                'Kursi',
                'Metode Pembayaran',
                'Referensi Bayar',
                'Total Tarif (Rp)',
                'Status Bayar',
                'Status Check-in',
            ]);

            foreach ($bookings as $booking) {
                fputcsv($out, [
                    $booking->booking_code,
                    $booking->schedule->departure_date->format('Y-m-d'),
                    substr($booking->schedule->departure_time, 0, 5),
                    $booking->schedule->transitRoute->code,
                    $booking->passenger_name,
                    $booking->passenger_phone,
                    $booking->boarding_stop,
                    $booking->seat_count,
                    $booking->paymentMethodLabel(),
                    $booking->payment_reference ?? '-',
                    $booking->total_fare,
                    $booking->paymentStatusLabel(),
                    $booking->checkinStatusLabel(),
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function verifyCode(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'booking_code' => ['required', 'string', 'max:30'],
        ]);

        $code = strtoupper(trim($validated['booking_code']));
        $booking = Booking::where('booking_code', $code)->first();

        if (! $booking) {
            return back()->with('error', "Kode tiket {$code} tidak ditemukan dalam basis data.");
        }

        if ($booking->payment_status === 'cancelled') {
            return back()->with('error', "Tiket {$code} berstatus dibatalkan sehingga tidak dapat check-in.");
        }

        $booking->update([
            'payment_status' => 'paid',
            'paid_at' => $booking->paid_at ?? now(),
            'checkin_status' => 'checked_in',
            'checked_in_at' => now(),
        ]);

        return back()->with('success', "Tiket {$code} atas nama {$booking->passenger_name} telah dilunasi dan diverifikasi check-in.");
    }

    public function bulkAction(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'in:mark_paid,checkin'],
            'booking_ids' => ['required', 'array', 'min:1'],
            'booking_ids.*' => ['integer', 'exists:bookings,id'],
        ], [
            'booking_ids.required' => 'Pilih minimal satu transaksi tiket untuk menjalankan aksi massal.',
        ]);

        $affected = 0;

        DB::transaction(function () use ($validated, &$affected) {
            $bookings = Booking::whereIn('id', $validated['booking_ids'])->lockForUpdate()->get();

            foreach ($bookings as $booking) {
                if ($booking->payment_status === 'cancelled') {
                    continue;
                }

                if ($validated['action'] === 'mark_paid' && $booking->payment_status === 'pending') {
                    $booking->update([
                        'payment_status' => 'paid',
                        'paid_at' => now(),
                    ]);
                    $affected++;
                } elseif ($validated['action'] === 'checkin' && $booking->checkin_status === 'not_checked_in') {
                    $booking->update([
                        'payment_status' => 'paid',
                        'paid_at' => $booking->paid_at ?? now(),
                        'checkin_status' => 'checked_in',
                        'checked_in_at' => now(),
                    ]);
                    $affected++;
                }
            }
        });

        if ($affected === 0) {
            return back()->with('error', 'Tidak ada tiket terpilih yang memenuhi syarat untuk aksi tersebut.');
        }

        $label = $validated['action'] === 'mark_paid' ? 'ditandai lunas' : 'diverifikasi check-in';

        return back()->with('success', "{$affected} tiket berhasil {$label}.");
    }

    public function markPaid(Booking $booking): RedirectResponse
    {
        if ($booking->payment_status === 'cancelled') {
            return back()->with('error', 'Tiket yang dibatalkan tidak dapat diubah menjadi lunas.');
        }

        $booking->update([
            'payment_status' => 'paid',
            'paid_at' => $booking->paid_at ?? now(),
        ]);

        return back()->with('success', "Pembayaran tiket {$booking->booking_code} ditandai lunas.");
    }

    public function checkIn(Booking $booking): RedirectResponse
    {
        if ($booking->payment_status !== 'paid') {
            return back()->with('error', 'Pastikan status pembayaran tiket sudah lunas sebelum check-in.');
        }

        $booking->update([
            'checkin_status' => 'checked_in',
            'checked_in_at' => now(),
        ]);

        return back()->with('success', "Penumpang {$booking->passenger_name} berhasil check-in.");
    }

    public function cancel(Booking $booking): RedirectResponse
    {
        DB::transaction(function () use ($booking) {
            $locked = Booking::lockForUpdate()->findOrFail($booking->id);

            if ($locked->payment_status === 'cancelled') {
                return;
            }

            $locked->update(['payment_status' => 'cancelled']);
            Schedule::where('id', $locked->schedule_id)->increment('available_seats', $locked->seat_count);
        });

        return back()->with('success', "Tiket {$booking->booking_code} dibatalkan dan kursi telah dikembalikan.");
    }

    private function filteredQuery(Request $request): Builder
    {
        $query = Booking::with(['schedule.transitRoute', 'schedule.vehicle']);

        if ($request->filled('payment_status')) {
            $query->where('payment_status', (string) $request->input('payment_status'));
        }

        if ($request->filled('checkin_status')) {
            $query->where('checkin_status', (string) $request->input('checkin_status'));
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', (string) $request->input('payment_method'));
        }

        if ($request->filled('transit_route_id')) {
            $routeId = (int) $request->input('transit_route_id');
            $query->whereHas('schedule', fn ($sq) => $sq->where('transit_route_id', $routeId));
        }

        if ($request->filled('date')) {
            $date = (string) $request->input('date');
            $query->whereHas('schedule', fn ($sq) => $sq->whereDate('departure_date', $date));
        }

        if ($request->filled('q')) {
            $search = trim((string) $request->input('q'));
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                    ->orWhere('payment_reference', 'like', "%{$search}%")
                    ->orWhere('passenger_name', 'like', "%{$search}%")
                    ->orWhere('passenger_phone', 'like', "%{$search}%");
            });
        }

        $sort = (string) $request->input('sort', 'latest');
        match ($sort) {
            'fare_desc' => $query->orderByDesc('total_fare'),
            'oldest' => $query->oldest(),
            default => $query->latest(),
        };

        return $query;
    }
}
