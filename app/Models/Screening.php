<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Screening extends Model
{
    protected $fillable = [
        'user_id',
        'cough_duration_days',
        'has_fever',
        'has_night_sweat',
        'has_weight_loss',
        'has_chest_pain',
        'has_bloody_cough',
        'has_contact_with_tb',
        'risk_level',
        'recommendation',
    ];

    protected $casts = [
        'has_fever' => 'boolean',
        'has_night_sweat' => 'boolean',
        'has_weight_loss' => 'boolean',
        'has_chest_pain' => 'boolean',
        'has_bloody_cough' => 'boolean',
        'has_contact_with_tb' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
