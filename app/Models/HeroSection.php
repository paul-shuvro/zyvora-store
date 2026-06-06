<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSection extends Model
{
    public const DEFAULT_IMAGES = [
        'main_image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?q=80&w=1600',
        'electronics_image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=1000',
        'fashion_image' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?q=80&w=1000',
    ];

    public const DEFAULT_CONTENT = [
        'badge_text' => 'Zyvora Editorial 2026',
        'title' => 'Beyond Shopping',
        'description' => 'Premium fashion, beauty, sport, kits, electronics, and lifestyle pieces curated for the new everyday.',
        'primary_button_text' => 'Shop New',
        'primary_button_url' => '/products',
        'secondary_button_text' => 'Explore Fashion',
        'secondary_button_url' => '/categories/fashion',
    ];

    protected $fillable = [
        'main_image',
        'electronics_image',
        'fashion_image',
        'badge_text',
        'title',
        'description',
        'primary_button_text',
        'primary_button_url',
        'secondary_button_text',
        'secondary_button_url',
    ];

    public function imageUrl(string $field): string
    {
        $path = $this->{$field};

        if ($path) {
            return asset('storage/'.$path);
        }

        return self::DEFAULT_IMAGES[$field] ?? '';
    }

    public function content(string $field): string
    {
        return (string) ($this->{$field} ?: self::DEFAULT_CONTENT[$field] ?? '');
    }
}
