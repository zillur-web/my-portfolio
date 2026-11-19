<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    protected $fillable = [
        'category',
        'name',
        'percent',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'percent' => 'integer',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
