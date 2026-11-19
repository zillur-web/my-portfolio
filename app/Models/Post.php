<?php

namespace App\Models;

use App\Support\PostHtml;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Post extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category_id',
        'excerpt',
        'body',
        'image',
        'template',
        'published_at',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'is_published' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Post $post): void {
            $base = Str::slug($post->slug ?: $post->title) ?: 'note';
            $candidate = $base;
            $suffix = 2;

            while (static::query()
                ->where('slug', $candidate)
                ->when($post->exists, fn (Builder $query) => $query->whereKeyNot($post->id))
                ->exists()) {
                $candidate = $base.'-'.$suffix;
                $suffix++;
            }

            $post->slug = $candidate;

            if ($post->is_published && $post->published_at === null) {
                $post->published_at = now();
            }
        });
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @param  Builder<Post>  $query
     * @return Builder<Post>
     */
    public function scopeInCategory(Builder $query, Category $category): Builder
    {
        $ids = $category->children()->pluck('id')->push($category->id);

        return $query->whereIn('category_id', $ids);
    }

    /**
     * @param  Builder<Post>  $query
     * @return Builder<Post>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('is_published', true)
            ->where(function (Builder $query): void {
                $query->whereNull('published_at')->orWhere('published_at', '<=', now());
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id');
    }

    /**
     * @return array<string, string>
     */
    public static function templates(): array
    {
        return [
            'essay' => 'Essay',
            'feature' => 'Cover',
            'magazine' => 'Magazine',
        ];
    }

    public function templateKey(): string
    {
        $template = (string) $this->template;

        return array_key_exists($template, self::templates()) ? $template : 'essay';
    }

    public function html(): string
    {
        return app(PostHtml::class)->render((string) $this->body);
    }

    public function summary(): string
    {
        if (filled($this->excerpt)) {
            return $this->excerpt;
        }

        $text = trim(preg_replace('/\s+/', ' ', strip_tags((string) $this->body)) ?? '');

        return Str::limit($text, 180);
    }
}
