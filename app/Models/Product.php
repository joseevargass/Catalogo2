<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'price',
        'description',
        'image',
        'category',
        'stock',
        'is_featured',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_featured' => 'boolean',
            'stock' => 'integer',
        ];
    }

    /**
     * Helper to get the price formatted as currency (€).
     */
    public function getFormattedPriceAttribute(): string
    {
        return number_format($this->price, 2, ',', '.') . ' €';
    }

    /**
     * Helper to get original price before discount if featured/offer.
     */
    public function getOriginalPriceAttribute(): ?string
    {
        if ($this->is_featured) {
            $original = $this->price * 1.25;
            return number_format($original, 2, ',', '.') . ' €';
        }
        return null;
    }
}
