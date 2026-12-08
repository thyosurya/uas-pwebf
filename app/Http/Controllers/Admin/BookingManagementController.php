<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BookingManagementController extends Controller
{
    public function index(Request $request): View
    {
        $query = Booking::with(['schedule.transitRoute', 'schedule.vehicle'])
            ->latest();

        if ($request->filled('payment_status')) {
            $query->where('payment_status', (string) $request->input('payment_status'));
        }

        if ($request->filled('q')) {
            $search = trim((string) $request->input('q'));
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                    ->orWhere('passenger_name', 'like', "%{$search}%")
                    ->orWhere('passenger_phone', 'like', "%{$search}%");
            });
        }

        $bookings = $query->get();

        return view('admin.bookings.index', compact('bookings'));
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
            'checkin_status' => 'checked_in',
            'checked_in_at' => now(),
        ]);

        return back()->with('success', "Tiket {$code} atas nama {$booking->passenger_name} telah dilunasi dan diverifikasi check-in.");
    }

    public function markPaid(Booking $booking): RedirectResponse
    {
        if ($booking->payment_status === 'cancelled') {
            return back()->with('error', 'Tiket yang dibatalkan tidak dapat diubah menjadi lunas.');
        }

        $booking->update(['payment_status' => 'paid']);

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
}
