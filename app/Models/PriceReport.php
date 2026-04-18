<?php
// app/Models/PriceReport.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PriceReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'station_id',
        'user_id',
        'fuel_type',
        'price',
        'photo_path',
        'status',
        'verified_by',
        'verified_at',
        'rejection_reason'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'verified_at' => 'datetime',
    ];

    // Relationships
    public function station()
    {
        return $this->belongsTo(Station::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function observation()
    {
        return $this->hasOne(Observation::class);
    }
}
