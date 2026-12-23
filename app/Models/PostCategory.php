<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class PostCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected static function booted(): void
    {
        static::creating(function (PostCategory $c) {
            if (!$c->slug) {
                $c->slug = Str::slug($c->name) ?: 'kategori-komunitas';
            }
        });
    }

    public function posts() { return $this->hasMany(Post::class); }
}
