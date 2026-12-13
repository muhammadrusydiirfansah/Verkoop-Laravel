<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Schedule extends Model
{
    protected $fillable = [
        'day',
        'start_time',
        'end_time',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function officers(): BelongsToMany
    {
        return $this->belongsToMany(Officer::class, 'schedule_officer')
            ->withPivot('sort_order')
            ->orderByPivot('sort_order');
    }

    public function departments(): BelongsToMany
    {
        return $this->belongsToMany(Department::class, 'department_schedule')
            ->withPivot('sort_order')
            ->orderByPivot('sort_order');
    }
}
