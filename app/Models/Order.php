<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUSES = [
        'menunggu_pembayaran',
        'menunggu_konfirmasi',
        'diproses',
        'dikirim',
        'selesai',
        'dibatalkan',
    ];

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'subtotal' => 'integer',
            'shipping_cost' => 'integer',
            'total' => 'integer',
            'confirmed_at' => 'datetime',
            'shipped_at' => 'datetime',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function user() { return $this->belongsTo(User::class)->withTrashed(); }
    public function store() { return $this->belongsTo(Store::class)->withTrashed(); }
    public function address() { return $this->belongsTo(Address::class)->withTrashed(); }
    public function items() { return $this->hasMany(OrderItem::class); }
    public function payment() { return $this->hasOne(Payment::class); }

    public function isFinal(): bool
    {
        return in_array($this->status, ['selesai', 'dibatalkan'], true);
    }

    public function canBeCancelledByCustomer(): bool
    {
        return in_array($this->status, ['menunggu', 'menunggu_pembayaran', 'menunggu_konfirmasi'], true);
    }

    /** Step index (0..4) for visual order tracking stepper. Returns -1 when cancelled. */
    public function stepIndex(): int
    {
        return match ($this->status) {
            'menunggu', 'menunggu_pembayaran' => 0,
            'dikonfirmasi', 'menunggu_konfirmasi' => 1,
            'diproses' => 2,
            'dikirim' => 3,
            'selesai' => 4,
            default => -1,
        };
    }

    /** Batalkan pesanan dan kembalikan stok secara atomik (dalam transaksi). */
    public function cancel(?int $byUserId = null, string $reason = 'dibatalkan'): void
    {
        DB::transaction(function () use ($byUserId, $reason) {
            $order = Order::whereKey($this->id)->lockForUpdate()->first();
            if (!$order || $order->isFinal()) {
                return;
            }
            foreach ($order->items as $item) {
                if ($item->product_id && ($p = Product::withTrashed()->lockForUpdate()->find($item->product_id))) {
                    $p->increment('stock', $item->quantity);
                    $p->refresh();
                    StockHistory::create([
                        'product_id' => $p->id,
                        'user_id' => $byUserId,
                        'change' => $item->quantity,
                        'stock_after' => $p->stock,
                        'note' => 'Pesanan ' . $order->code . ' ' . $reason,
                    ]);
                }
            }
            $order->update([
                'status' => 'dibatalkan',
                'cancelled_at' => now(),
            ]);
            if ($order->payment && $order->payment->status !== 'lunas') {
                $order->payment->update(['status' => 'dibatalkan']);
            }
            $this->status = 'dibatalkan';
        });
    }
}
