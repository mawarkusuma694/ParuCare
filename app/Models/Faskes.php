<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faskes extends Model
{
    protected $fillable = [
        'name',
        'type',
        'address',
        'latitude',
        'longitude',
        'phone',
        'email',
        'opening_hours',
        'services',
        'has_sputum_test',
        'has_xray',
        'is_active',
    ];

    protected $casts = [
        'has_sputum_test' => 'boolean',
        'has_xray' => 'boolean',
        'is_active' => 'boolean',
    ];
}
