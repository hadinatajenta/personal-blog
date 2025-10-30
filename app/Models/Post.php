<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'author_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'status',
        'is_featured',
        'read_time_minutes',
        'hero_image_path',
        'scheduled_for',
        'published_at',
        'meta',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'scheduled_for' => 'datetime',
        'published_at' => 'datetime',
        'meta' => 'array',
    ];

    protected static function booted(): void
    {
        static::saving(function (Post $post) {
            if (empty($post->slug)) {
                $post->slug = Str::slug($post->title).'-'.Str::random(4);
            }

            if ($post->status === 'published' && is_null($post->published_at)) {
                $post->published_at = now();
            }
        });
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class)->withTimestamps();
    }

    public function keywords(): BelongsToMany
    {
        return $this->belongsToMany(Keyword::class)->withTimestamps();
    }

    public function scopeFilterStatus($query, ?string $status)
    {
        if ($status && in_array($status, ['draft', 'scheduled', 'published', 'archived'])) {
            $query->where('status', $status);
        }
    }

    public function scopeSearch($query, ?string $term)
    {
        if ($term) {
            $query->where(function ($inner) use ($term) {
                $inner->where('title', 'like', "%{$term}%")
                    ->orWhere('excerpt', 'like', "%{$term}%");
            });
        }
    }

    public function metaValue(string $key, $default = null)
    {
        return Arr::get($this->meta ?? [], $key, $default);
    }
}

