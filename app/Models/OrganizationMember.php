<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganizationMember extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'position',
        'description',
        'photo_path',
        'sort_order',
        'is_coordinator',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_coordinator' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
