<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransitRoute extends Model
{
    use HasFactory;

    protected $table = 'transit_routes';

    protected $fillable = [
        'code',
        'name',
        'origin_terminal_id',
        'destination_terminal_id',
        'stops',
        'distance_km',
        'estimated_minutes',
        'fare',
        'vehicle_category',
        'corridor_color',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'stops' => 'array',
            'distance_km' => 'decimal:1',
            'estimated_minutes' => 'integer',
            'fare' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function originTerminal()
    {
        return $this->belongsTo(Terminal::class, 'origin_terminal_id');
    }

    public function destinationTerminal()
    {
        return $this->belongsTo(Terminal::class, 'destination_terminal_id');
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'transit_route_id');
    }

    public function serviceReports()
    {
        return $this->hasMany(ServiceReport::class, 'transit_route_id');
    }

    public function formattedFare(): string
    {
        return 'Rp ' . number_format($this->fare, 0, ',', '.');
    }
}
