<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Refrigerator extends Model
{
    protected $fillable = [
        'blood_bank_id',
        'name',
        'location',
        'temperature_range_min',
        'temperature_range_max',
        'status',
    ];

    public function bloodBank(): BelongsTo
    {
        return $this->belongsTo(BloodBank::class);
    }

    public function temperatureLogs(): HasMany
    {
        return $this->hasMany(TemperatureLog::class);
    }

    public function bloodBags(): HasMany
    {
        return $this->hasMany(BloodBag::class);
    }

    public function latestTemperatureLog()
    {
        return $this->hasOne(TemperatureLog::class)->latestOfMany();
    }
}
