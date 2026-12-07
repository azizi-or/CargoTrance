<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VoyageStop extends Model
{
    use HasFactory;

    protected $fillable = [
        'voyage_id',
        'location_id',
        'stop_order',
        'estimated_arrival',
        'estimated_departure',
        'actual_arrival',
        'actual_departure',
    ];

    protected function casts(): array
    {
        return [
            'stop_order' => 'integer',
            'estimated_arrival' => 'datetime',
            'estimated_departure' => 'datetime',
            'actual_arrival' => 'datetime',
            'actual_departure' => 'datetime',
        ];
    }

    public function voyage(): BelongsTo
    {
        return $this->belongsTo(Voyage::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }
}