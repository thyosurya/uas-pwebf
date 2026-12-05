<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_number',
        'user_id',
        'reporter_name',
        'reporter_phone',
        'transit_route_id',
        'vehicle_id',
        'category',
        'message',
        'status',
        'operator_note',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transitRoute()
    {
        return $this->belongsTo(TransitRoute::class, 'transit_route_id');
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function categoryLabel(): string
    {
        return match ($this->category) {
            'ketepatan_waktu' => 'Ketepatan Waktu',
            'kondisi_armada' => 'Kondisi Armada',
            'fasilitas_halte' => 'Fasilitas Halte',
            'pelayanan_pengemudi' => 'Pelayanan Pengemudi',
            default => 'Lainnya',
        };
    }
}
