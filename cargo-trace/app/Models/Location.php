<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'location_name',
        'port_code',
        'country',
        'latitude',
        'longitude',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    public function originRequests(): HasMany
    {
        return $this->hasMany(ShipmentRequest::class, 'origin_id');
    }

    public function destinationRequests(): HasMany
    {
        return $this->hasMany(ShipmentRequest::class, 'destination_id');
    }

    public function originVoyages(): HasMany
    {
        return $this->hasMany(Voyage::class, 'origin_id');
    }

    public function destinationVoyages(): HasMany
    {
        return $this->hasMany(Voyage::class, 'destination_id');
    }

    public function voyageStops(): HasMany
    {
        return $this->hasMany(VoyageStop::class);
    }
}