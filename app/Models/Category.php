<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected static function booted(): void
    {
        static::creating(function (Category $c) {
            if (!$c->slug) {
                $c->slug = Str::slug($c->name) ?: 'kategori';
            }
        });
    }

    public function products() { return $this->hasMany(Product::class); }
}
