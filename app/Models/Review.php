<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_hidden' => 'boolean',
        ];
    }

    public function user() { return $this->belongsTo(User::class)->withTrashed(); }
    public function product() { return $this->belongsTo(Product::class)->withTrashed(); }
    public function order() { return $this->belongsTo(Order::class)->withTrashed(); }

    public function scopeVisible($q) { return $q->where('is_hidden', false); }
}
