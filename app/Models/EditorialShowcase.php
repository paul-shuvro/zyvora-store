<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EditorialShowcase extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'image',
        'image_position',
        'button_text',
        'button_url',
        'sort_order',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function imageUrl(): ?string
    {
        if (! $this->image) {
            return null;
        }

        return asset('storage/'.$this->image);
    }
}
