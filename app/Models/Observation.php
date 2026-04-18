<?php
// app/Models/Observation.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Observation extends Model
{
    use HasFactory;

    protected $fillable = [
        'price_report_id',
        'observer_id',
        'action',
        'notes'
    ];

    // Relationships
    public function priceReport()
    {
        return $this->belongsTo(PriceReport::class);
    }

    public function observer()
    {
        return $this->belongsTo(User::class, 'observer_id');
    }
}
