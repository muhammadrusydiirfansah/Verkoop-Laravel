<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class HomeStatistic extends Model
{
    protected $fillable = [
        'slug',
        'label',
        'value',
        'source_type',
        'icon',
        'sort_order',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    protected function displayValue(): Attribute
    {
        return Attribute::get(fn () => match ($this->source_type) {
            'products_count' => (string) Product::where('is_available', true)->count(),
            'partners_count' => (string) Partner::where('is_active', true)->count(),
            default => $this->value ?? '',
        });
    }
}
