<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class HeroSection extends Model
{
    public const DEFAULT_IMAGES = [
        'main_image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?q=80&w=1600',
        'electronics_image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=1000',
        'fashion_image' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?q=80&w=1000',
    ];

    protected $fillable = [
        'main_image',
        'electronics_image',
        'fashion_image',
    ];

    public function imageUrl(string $field): string
    {
        $path = $this->{$field};

        if ($path) {
            return Storage::disk('public')->url($path);
        }

        return self::DEFAULT_IMAGES[$field] ?? '';
    }
}
