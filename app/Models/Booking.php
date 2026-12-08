<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code',
        'schedule_id',
        'user_id',
        'passenger_name',
        'passenger_phone',
        'boarding_stop',
        'seat_count',
        'total_fare',
        'payment_method',
        'payment_reference',
        'payment_status',
        'paid_at',
        'checkin_status',
        'checked_in_at',
    ];

    protected function casts(): array
    {
        return [
            'seat_count' => 'integer',
            'total_fare' => 'integer',
            'paid_at' => 'datetime',
            'checked_in_at' => 'datetime',
        ];
    }

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function paymentStatusLabel(): string
    {
        return match ($this->payment_status) {
            'pending' => 'Menunggu Pembayaran',
            'paid' => 'Lunas',
            'cancelled' => 'Dibatalkan',
            default => ucfirst($this->payment_status),
        };
    }

    public function paymentMethodLabel(): string
    {
        return match ($this->payment_method) {
            'qris' => 'QRIS Loket Digital',
            'transfer' => 'Transfer Bank Lokal',
            default => 'Tunai di Terminal',
        };
    }

    public function checkinStatusLabel(): string
    {
        return $this->checkin_status === 'checked_in' ? 'Sudah Check-in' : 'Belum Check-in';
    }
}
