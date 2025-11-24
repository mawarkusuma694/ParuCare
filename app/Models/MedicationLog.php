<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicationLog extends Model
{
    protected $fillable = [
        'medication_id',
        'log_date',
        'taken_time',
        'is_taken',
        'notes',
    ];

    protected $casts = [
        'log_date' => 'date',
        'taken_time' => 'datetime',
        'is_taken' => 'boolean',
    ];

    public function medication(): BelongsTo
    {
        return $this->belongsTo(Medication::class);
    }
}
