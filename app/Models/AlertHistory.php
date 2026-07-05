<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlertHistory extends Model
{
    protected $fillable = [
        'refrigerator_id',
        'severity',
        'type',
        'message',
        'status',
        'resolved',
        'triggered_at',
    ];

    protected $casts = [
        'resolved' => 'boolean',
        'triggered_at' => 'datetime',
    ];

    public function refrigerator(): BelongsTo
    {
        return $this->belongsTo(Refrigerator::class);
    }
}
