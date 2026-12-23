<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Store extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::creating(function (Store $s) {
            if (!$s->slug) {
                $s->slug = self::uniqueSlug($s->name);
            }
        });
    }

    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'toko';
        $slug = $base;
        $i = 1;
        while (static::withTrashed()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }

    public function user() { return $this->belongsTo(User::class)->withTrashed(); }
    public function products() { return $this->hasMany(Product::class); }
    public function orders() { return $this->hasMany(Order::class); }
    public function reviews() { return $this->hasManyThrough(Review::class, Product::class); }

    public function scopeActive($q) { return $q->where('is_active', true); }

    public function getLogoUrlAttribute(): ?string
    {
        if (!$this->logo) {
            return null;
        }
        return str_starts_with($this->logo, 'images/')
            ? asset($this->logo)
            : asset('storage/' . ltrim($this->logo, '/'));
    }

    public function getBannerUrlAttribute(): ?string
    {
        if (!$this->banner) {
            return null;
        }
        return str_starts_with($this->banner, 'images/')
            ? asset($this->banner)
            : asset('storage/' . ltrim($this->banner, '/'));
    }

    public function averageRating(): float
    {
        return round((float) $this->reviews()->where('reviews.is_hidden', false)->avg('rating'), 1);
    }
}
