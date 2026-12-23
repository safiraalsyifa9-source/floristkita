<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'posts';
    protected $guarded = [];

    protected function casts(): array
    {
        return ['views_count' => 'integer'];
    }

    protected static function booted(): void
    {
        static::creating(function (Post $p) {
            if (!$p->slug) {
                $p->slug = self::uniqueSlug($p->title);
            }
        });
    }

    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'postingan';
        $slug = $base;
        $i = 1;
        while (static::withTrashed()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }

    public function user() { return $this->belongsTo(User::class)->withTrashed(); }
    public function category() { return $this->belongsTo(PostCategory::class, 'post_category_id')->withTrashed(); }
    public function comments() { return $this->hasMany(Comment::class, 'post_id'); }
    public function visibleComments() { return $this->hasMany(Comment::class, 'post_id')->where('is_hidden', false); }
    public function likes() { return $this->hasMany(Like::class, 'post_id'); }
    public function reports() { return $this->hasMany(PostReport::class, 'post_id'); }

    public function scopePublished($q) { return $q->where('status', 'published'); }

    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }
        $img = ltrim($this->image, '/');
        if (str_starts_with($img, 'images/')) {
            return asset($img);
        }
        return asset('storage/' . $img);
    }
}
