<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Carrier extends Model
{
    use HasFactory;

    protected $fillable = [
        'carrier_name',
        'country',
        'contact_email',
        'phone',
        'status',
    ];

    public function vessels(): HasMany
    {
        return $this->hasMany(Vessel::class);
    }
}