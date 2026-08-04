<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SitePage extends Model
{
    protected $guarded = [];
    protected $casts = [
        'images' => 'array',
        'links' => 'array',
        'metadata' => 'array',
        'is_published' => 'boolean',
    ];
}
