<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'category',
        'description',
        'icon',
        'gradient',
        'image',
        'techs',
        'live_url',
        'github_url',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'techs' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
