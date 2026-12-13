<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Officer extends Model
{
    protected $fillable = [
        'name',
    ];

    public function schedules(): BelongsToMany
    {
        return $this->belongsToMany(Schedule::class, 'schedule_officer')
            ->withPivot('sort_order')
            ->orderByPivot('sort_order');
    }
}
