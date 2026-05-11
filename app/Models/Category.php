<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'image',
        'product_count',
        'status',
        'sort_order',
    ];

    public function imageUrl(): string
    {
        if (! $this->image) {
            return '';
        }

        if (Str::startsWith($this->image, ['http://', 'https://'])) {
            return $this->image;
        }

        return asset('storage/'.$this->image);
    }

    public function hasLocalImage(): bool
    {
        return $this->image && ! Str::startsWith($this->image, ['http://', 'https://']);
    }
}
