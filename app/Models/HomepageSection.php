<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class HomepageSection extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'subtitle',
        'title',
        'description',
        'button_text',
        'css_class',
        'status',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'homepage_section_product')
            ->withPivot('sort_order')
            ->withTimestamps()
            ->orderBy('homepage_section_product.sort_order')
            ->orderBy('products.name');
    }
}
