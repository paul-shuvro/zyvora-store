<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnnouncementMessage extends Model
{
    protected $fillable = [
        'message',
        'sort_order',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'status' => 'boolean',
        ];
    }
}
