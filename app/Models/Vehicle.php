<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'unit_code',
        'plate_number',
        'category',
        'brand_model',
        'seat_capacity',
        'manufacture_year',
        'driver_id',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'seat_capacity' => 'integer',
            'manufacture_year' => 'integer',
        ];
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'operating' => 'Beroperasi',
            'maintenance' => 'Perawatan',
            'inactive' => 'Nonaktif',
            default => ucfirst($this->status),
        };
    }
}
