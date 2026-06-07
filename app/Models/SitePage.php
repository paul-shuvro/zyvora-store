<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SitePage extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'description',
        'heading',
        'intro',
        'sections',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sections' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
