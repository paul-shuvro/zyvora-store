<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'category_name',
        'name',
        'slug',
        'image',
        'short_description',
        'description',
        'sku',
        'stock_quantity',
        'brand',
        'featured',
        'price',
        'old_price',
        'rating',
        'is_trending',
        'status',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'old_price' => 'decimal:2',
            'rating' => 'decimal:1',
            'stock_quantity' => 'integer',
            'featured' => 'boolean',
            'is_trending' => 'boolean',
            'status' => 'boolean',
        ];
    }

    public function imageUrl(): string
    {
        if (! $this->image) {
            return '';
        }

        if (Str::startsWith($this->image, ['http://', 'https://'])) {
            return '';
        }

        return asset('storage/'.$this->image);
    }

    public function hasLocalImage(): bool
    {
        return $this->image && ! Str::startsWith($this->image, ['http://', 'https://']);
    }

    public function homepageSections(): BelongsToMany
    {
        return $this->belongsToMany(HomepageSection::class, 'homepage_section_product')
            ->withPivot('sort_order')
            ->withTimestamps();
    }

    public function discountPercentage(): ?int
    {
        if (! $this->old_price || $this->old_price <= $this->price) {
            return null;
        }

        return (int) round((($this->old_price - $this->price) / $this->old_price) * 100);
    }
}
