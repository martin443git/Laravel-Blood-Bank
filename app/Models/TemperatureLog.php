<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TemperatureLog extends Model
{
    protected $fillable = [
        'refrigerator_id',
        'temperature',
        'recorded_at',
        'status',
    ];

    protected $casts = [
        'recorded_at' => 'datetime',
        'temperature' => 'float',
    ];

    public function refrigerator(): BelongsTo
    {
        return $this->belongsTo(Refrigerator::class);
    }

    public function getIsCriticalAttribute(): bool
    {
        return $this->status === 'critical';
    }

    public function getStatusAttribute($value): string
    {
        if ($value !== null && $value !== '') {
            return $value;
        }

        if ($this->temperature > 8 || $this->temperature < 2) {
            return 'critical';
        }

        if ($this->temperature >= 6) {
            return 'warning';
        }

        return 'safe';
    }
}
