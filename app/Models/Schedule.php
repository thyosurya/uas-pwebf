<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'schedule_code',
        'transit_route_id',
        'vehicle_id',
        'driver_id',
        'departure_date',
        'departure_time',
        'arrival_time',
        'available_seats',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'departure_date' => 'date',
            'available_seats' => 'integer',
        ];
    }

    public function transitRoute()
    {
        return $this->belongsTo(TransitRoute::class, 'transit_route_id');
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'scheduled' => 'Terjadwal',
            'departed' => 'Dalam Perjalanan',
            'arrived' => 'Tiba di Tujuan',
            'cancelled' => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }
}
