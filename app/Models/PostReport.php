<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostReport extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['reviewed_at' => 'datetime'];
    }

    public function post() { return $this->belongsTo(Post::class, 'post_id')->withTrashed(); }
    public function user() { return $this->belongsTo(User::class)->withTrashed(); }
    public function reviewer() { return $this->belongsTo(User::class, 'reviewed_by')->withTrashed(); }
}
