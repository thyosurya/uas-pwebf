<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Terminal extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'type',
        'district',
        'address',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function originRoutes()
    {
        return $this->hasMany(TransitRoute::class, 'origin_terminal_id');
    }

    public function destinationRoutes()
    {
        return $this->hasMany(TransitRoute::class, 'destination_terminal_id');
    }
}
