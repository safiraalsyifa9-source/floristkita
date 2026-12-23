<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Comment extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'comments';
    protected $guarded = [];

    protected function casts(): array
    {
        return ['is_hidden' => 'boolean'];
    }

    public function user() { return $this->belongsTo(User::class)->withTrashed(); }
    public function post() { return $this->belongsTo(Post::class, 'post_id')->withTrashed(); }

    public function scopeVisible($q) { return $q->where('is_hidden', false); }
}
