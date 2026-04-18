<?php
// app/Models/Station.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Station extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'brand',
        'address',
        'municipality',
        'latitude',
        'longitude',
        'qr_code',
        'is_active'
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function priceReports()
    {
        return $this->hasMany(PriceReport::class);
    }

    public function latestApprovedPrice($fuelType = null)
    {
        $query = $this->priceReports()
            ->where('status', 'approved')
            ->orderBy('created_at', 'desc');

        if ($fuelType) {
            $query->where('fuel_type', $fuelType);
        }

        return $query->first();
    }
}
