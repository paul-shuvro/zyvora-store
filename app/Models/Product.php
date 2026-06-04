<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    private const DETAIL_LABELS = [
        'Team Style',
        'Player Number',
        'Material',
        'Category',
        'Fit Type',
        'Sleeve Type',
        'Neck Style',
        'Fabric Features',
        'Sole Type',
        'Feature',
        'Comfort',
        'Support',
        'Closure Type',
        'Water Resistance',
        'Design',
        'Usage',
        'Terrain',
        'Style',
        'Care',
        'Available Sizes',
        'Color',
        'Comfort Level',
        'Ideal For',
        'Brand',
        'Model',
        'Size',
        'Weight',
        'Dimensions',
        'Warranty',
        'Includes',
        'Origin',
        'Gender',
        'Age Group',
        'Capacity',
        'Battery Life',
        'Connectivity',
        'Compatibility',
    ];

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

    public function wishedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'wishlists')->withTimestamps();
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->reviews()->where('is_approved', true);
    }

    public function galleryImages(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('slot');
    }

    public function discountPercentage(): ?int
    {
        if (! $this->old_price || $this->old_price <= $this->price) {
            return null;
        }

        return (int) round((($this->old_price - $this->price) / $this->old_price) * 100);
    }

    public function detailItems(): array
    {
        if (! $this->description) {
            return [];
        }

        $detailsText = Str::of($this->description)
            ->replace(["\r\n", "\r"], "\n")
            ->after('Product Details:')
            ->trim()
            ->toString();

        if ($detailsText === $this->description || $detailsText === '') {
            return [];
        }

        $lineItems = collect(explode("\n", $detailsText))
            ->map(fn (string $line) => trim($line))
            ->filter()
            ->map(function (string $line): ?array {
                if (! preg_match('/^([^:]{2,60}):\s*(.+)$/', $line, $match)) {
                    return null;
                }

                return [
                    'label' => trim($match[1]),
                    'value' => trim($match[2]),
                ];
            })
            ->filter()
            ->values()
            ->all();

        if (count($lineItems) > 1) {
            return $lineItems;
        }

        $labels = collect(self::DETAIL_LABELS)
            ->sortByDesc(fn (string $label) => strlen($label))
            ->map(fn (string $label) => preg_quote($label, '/'))
            ->implode('|');

        preg_match_all('/(?:^|\s)('.$labels.'):\s*/i', $detailsText, $matches, PREG_OFFSET_CAPTURE);

        if (count($matches[0]) === 0) {
            return [];
        }

        $items = [];

        foreach ($matches[0] as $index => $match) {
            $label = trim($matches[1][$index][0]);
            $valueStart = $match[1] + strlen($match[0]);
            $valueEnd = $matches[0][$index + 1][1] ?? strlen($detailsText);
            $value = trim(substr($detailsText, $valueStart, $valueEnd - $valueStart));

            if ($label !== '' && $value !== '') {
                $items[] = [
                    'label' => $label,
                    'value' => $value,
                ];
            }
        }

        return $items;
    }

    public function descriptionIntro(): string
    {
        if (! $this->description) {
            return '';
        }

        $description = Str::of($this->description)
            ->replace(["\r\n", "\r"], "\n")
            ->trim();

        if (! $description->contains('Product Details:')) {
            return $description->toString();
        }

        return $description->before('Product Details:')->trim()->toString();
    }
}
