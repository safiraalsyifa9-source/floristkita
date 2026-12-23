<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'price' => 'integer',
            'stock' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Product $p) {
            if (!$p->slug) {
                $p->slug = self::uniqueSlug($p->name);
            }
        });
    }

    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'produk';
        $slug = $base;
        $i = 1;
        while (static::withTrashed()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }

    public function store() { return $this->belongsTo(Store::class)->withTrashed(); }
    public function category() { return $this->belongsTo(Category::class)->withTrashed(); }
    public function images() { return $this->hasMany(ProductImage::class)->orderBy('sort_order')->orderBy('id'); }
    public function reviews() { return $this->hasMany(Review::class); }
    public function visibleReviews() { return $this->hasMany(Review::class)->where('is_hidden', false); }
    public function wishlists() { return $this->hasMany(Wishlist::class); }
    public function orderItems() { return $this->hasMany(OrderItem::class); }
    public function stockHistories() { return $this->hasMany(StockHistory::class)->latest(); }

    public function getImageUrlAttribute(): string
    {
        if (!$this->image) {
            $primary = $this->relationLoaded('images') ? $this->images->first() : null;
            if ($primary) {
                return $primary->url;
            }
            return asset('images/products/default.svg');
        }

        $image = ltrim($this->image, '/');

        if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) {
            return $image;
        }
        if (str_starts_with($image, 'images/')) {
            return asset($image);
        }
        if (str_starts_with($image, 'products/')) {
            return asset('storage/' . $image);
        }

        return asset('storage/products/' . basename($image));
    }

    public function galleryUrls(): array
    {
        $urls = [$this->image_url];
        foreach ($this->images as $img) {
            $url = $img->url;
            if (!in_array($url, $urls, true)) {
                $urls[] = $url;
            }
        }
        return $urls;
    }

    public function scopeActive($q) { return $q->where('is_active', true); }
    public function scopeFeatured($q) { return $q->where('is_featured', true); }
}
