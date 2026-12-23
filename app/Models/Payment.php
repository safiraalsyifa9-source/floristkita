<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'paid_at' => 'datetime',
        ];
    }

    public function order() { return $this->belongsTo(Order::class)->withTrashed(); }
    public function verifiedBy() { return $this->belongsTo(User::class, 'verified_by')->withTrashed(); }

    public function getProofUrlAttribute(): ?string
    {
        if (!$this->proof_image) {
            return null;
        }
        return str_starts_with($this->proof_image, 'images/')
            ? asset($this->proof_image)
            : asset('storage/' . ltrim($this->proof_image, '/'));
    }
}
