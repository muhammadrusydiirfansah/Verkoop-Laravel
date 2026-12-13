<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteInformation extends Model
{
    protected $table = 'website_informations';

    protected $fillable = [
        'slug',
        'section',
        'label',
        'title',
        'content',
        'icon',
        'image_path',
        'url',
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
}
