<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'category_name',
        'name',
        'slug',
        'image',
        'price',
        'old_price',
        'rating',
        'is_trending',
        'is_best_seller',
        'is_new_arrival',
        'status',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'old_price' => 'decimal:2',
            'rating' => 'decimal:1',
            'is_trending' => 'boolean',
            'is_best_seller' => 'boolean',
            'is_new_arrival' => 'boolean',
            'status' => 'boolean',
        ];
    }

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

    public function discountPercentage(): ?int
    {
        if (! $this->old_price || $this->old_price <= $this->price) {
            return null;
        }

        return (int) round((($this->old_price - $this->price) / $this->old_price) * 100);
    }
}
