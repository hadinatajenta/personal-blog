<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Keyword extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'intent',
        'tone',
    ];

    protected static function booted(): void
    {
        static::saving(function (Keyword $keyword) {
            if (empty($keyword->slug)) {
                $keyword->slug = Str::slug($keyword->name);
            }
        });
    }

    public function posts()
    {
        return $this->belongsToMany(Post::class)->withTimestamps();
    }
}

