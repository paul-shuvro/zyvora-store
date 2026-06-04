<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ProductImage extends Model
{
    protected $fillable = ['product_id', 'slot', 'path'];

    protected function casts(): array
    {
        return ['slot' => 'integer'];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function imageUrl(): string
    {
        if (! $this->path || Str::startsWith($this->path, ['http://', 'https://'])) {
            return '';
        }

        return asset('storage/'.$this->path);
    }
}
