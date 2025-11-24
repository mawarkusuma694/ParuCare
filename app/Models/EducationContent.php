<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationContent extends Model
{
    protected $fillable = [
        'title',
        'category',
        'content',
        'video_url',
        'image_path',
        'view_count',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];
}
