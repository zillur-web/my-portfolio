<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = [
        'parent_id',
        'name',
        'slug',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Category $category): void {
            $base = Str::slug($category->slug ?: $category->name) ?: 'topic';
            $candidate = $base;
            $suffix = 2;

            while (static::query()
                ->where('slug', $candidate)
                ->when($category->exists, fn (Builder $query) => $query->whereKeyNot($category->id))
                ->exists()) {
                $candidate = $base.'-'.$suffix;
                $suffix++;
            }

            $category->slug = $candidate;
        });
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    /**
     * @return HasMany<Category, $this>
     */
    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order')->orderBy('name');
    }

    /**
     * @return HasMany<Post, $this>
     */
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function label(): string
    {
        if ($this->parent) {
            return $this->parent->name.' / '.$this->name;
        }

        return $this->name;
    }
}
