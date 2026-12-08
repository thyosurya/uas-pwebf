<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function create(Schedule $schedule): View
    {
        $schedule->load(['transitRoute.originTerminal', 'transitRoute.destinationTerminal', 'vehicle', 'driver']);

        return view('public.book', compact('schedule'));
    }

    public function store(Request $request, Schedule $schedule): RedirectResponse
    {
        $validated = $request->validate([
            'passenger_name' => ['required', 'string', 'max:120'],
            'passenger_phone' => ['required', 'string', 'max:25'],
            'boarding_stop' => ['required', 'string', 'max:120'],
            'seat_count' => ['required', 'integer', 'min:1', 'max:6'],
            'payment_method' => ['required', 'in:tunai,qris,transfer'],
        ]);

        $booking = DB::transaction(function () use ($request, $schedule, $validated) {
            $lockedSchedule = Schedule::with('transitRoute')->lockForUpdate()->findOrFail($schedule->id);

            if ($lockedSchedule->status !== 'scheduled') {
                abort(422, 'Jadwal keberangkatan ini sudah tidak menerima pemesanan baru.');
            }

            if ($lockedSchedule->available_seats < (int) $validated['seat_count']) {
                return null;
            }

            $lockedSchedule->decrement('available_seats', (int) $validated['seat_count']);

            $bookingCode = 'TLK-' . now()->format('ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
            $paymentReference = 'PAY-' . now()->format('ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
            $totalFare = $lockedSchedule->transitRoute->fare * (int) $validated['seat_count'];

            return Booking::create([
                'booking_code' => $bookingCode,
                'schedule_id' => $lockedSchedule->id,
                'user_id' => $request->user()?->id,
                'passenger_name' => $validated['passenger_name'],
                'passenger_phone' => $validated['passenger_phone'],
                'boarding_stop' => $validated['boarding_stop'],
                'seat_count' => (int) $validated['seat_count'],
                'total_fare' => $totalFare,
                'payment_method' => $validated['payment_method'],
                'payment_reference' => $paymentReference,
                'payment_status' => 'pending',
                'checkin_status' => 'not_checked_in',
            ]);
        });

        if (! $booking) {
            return back()
                ->withInput()
                ->withErrors(['seat_count' => 'Jumlah kursi yang diminta melebihi sisa kursi yang tersedia.']);
        }

        return redirect()
            ->route('bookings.show', $booking->booking_code)
            ->with('success', 'Pemesanan tiket berhasil dibuat. Simpan kode tiket dan tunjukkan QR saat naik armada.');
    }

    public function show(string $bookingCode): View
    {
        $booking = Booking::with([
            'schedule.transitRoute.originTerminal',
            'schedule.transitRoute.destinationTerminal',
            'schedule.vehicle',
            'schedule.driver',
        ])->where('booking_code', strtoupper($bookingCode))->firstOrFail();

        return view('public.ticket', compact('booking'));
    }

    public function lookup(Request $request): View|RedirectResponse
    {
        if ($request->filled('booking_code')) {
            $code = strtoupper(trim((string) $request->input('booking_code')));
            $booking = Booking::where('booking_code', $code)->first();

            if (! $booking) {
                return back()->withInput()->withErrors([
                    'booking_code' => "Kode tiket {$code} tidak ditemukan di sistem.",
                ]);
            }

            return redirect()->route('bookings.show', $booking->booking_code);
        }

        return view('public.ticket-lookup');
    }

    public function confirmPayment(Request $request, string $bookingCode): RedirectResponse
    {
        $request->validate([
            'passenger_phone' => ['required', 'string', 'max:25'],
        ]);

        $result = DB::transaction(function () use ($request, $bookingCode) {
            $booking = Booking::lockForUpdate()
                ->where('booking_code', strtoupper($bookingCode))
                ->firstOrFail();

            if ($booking->passenger_phone !== trim((string) $request->input('passenger_phone'))) {
                return 'phone_mismatch';
            }

            if ($booking->payment_status === 'cancelled') {
                return 'cancelled';
            }

            if ($booking->payment_status === 'paid') {
                return 'already_paid';
            }

            if ($booking->payment_method === 'tunai') {
                return 'cash_only';
            }

            $booking->update([
                'payment_status' => 'paid',
                'paid_at' => now(),
            ]);

            return 'ok';
        });

        if ($result === 'phone_mismatch') {
            return back()->withErrors(['payment_phone' => 'Nomor telepon tidak cocok dengan data pemesanan tiket.']);
        }

        if ($result === 'cancelled') {
            return back()->with('error', 'Tiket yang sudah dibatalkan tidak dapat dikonfirmasi pembayarannya.');
        }

        if ($result === 'cash_only') {
            return back()->with('error', 'Metode tunai dikonfirmasi langsung oleh petugas terminal saat keberangkatan.');
        }

        return back()->with('success', 'Pembayaran digital berhasil dikonfirmasi. Status tiket Anda sekarang Lunas.');
    }

    public function cancelByPassenger(Request $request, string $bookingCode): RedirectResponse
    {
        $request->validate([
            'passenger_phone' => ['required', 'string', 'max:25'],
        ]);

        $cancelled = DB::transaction(function () use ($request, $bookingCode) {
            $booking = Booking::lockForUpdate()
                ->where('booking_code', strtoupper($bookingCode))
                ->firstOrFail();

            if ($booking->passenger_phone !== trim((string) $request->input('passenger_phone'))) {
                return 'phone_mismatch';
            }

            if ($booking->payment_status === 'cancelled' || $booking->checkin_status === 'checked_in') {
                return 'cannot_cancel';
            }

            $booking->update(['payment_status' => 'cancelled']);
            Schedule::where('id', $booking->schedule_id)->increment('available_seats', $booking->seat_count);

            return 'ok';
        });

        if ($cancelled === 'phone_mismatch') {
            return back()->withErrors(['passenger_phone' => 'Nomor telepon tidak cocok dengan data pemesanan tiket.']);
        }

        if ($cancelled === 'cannot_cancel') {
            return back()->with('error', 'Tiket yang sudah dibatalkan atau sudah check-in tidak dapat dibatalkan.');
        }

        return back()->with('success', 'Pemesanan tiket berhasil dibatalkan dan kursi telah dikembalikan.');
    }

    public function myBookings(Request $request): View
    {
        $bookings = Booking::with([
            'schedule.transitRoute.originTerminal',
            'schedule.transitRoute.destinationTerminal',
            'schedule.vehicle',
        ])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('public.my-bookings', compact('bookings'));
    }
}
