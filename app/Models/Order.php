<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    public const STATUS = [
        'diproses'     => 'Diproses',
        'dikemas'      => 'Dikemas',
        'siap_diambil' => 'Siap diambil',
        'selesai'      => 'Selesai',
        'dibatalkan'   => 'Dibatalkan',
    ];

    protected $guarded = [];

    protected $casts = ['cancelled_at' => 'datetime'];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function partner()
    {
        return $this->belongsTo(User::class, 'partner_id');
    }

    /** Pembeli hanya bisa membatalkan sebelum toko mulai mengemas. */
    public function canBeCancelledByBuyer(): bool
    {
        return $this->status === 'diproses';
    }

    /** Batalkan pesanan dan kembalikan stok. Return false kalau statusnya sudah tidak boleh dibatalkan. */
    public function cancel(string $by): bool
    {
        return DB::transaction(function () use ($by) {
            $order = static::whereKey($this->id)->lockForUpdate()->first();

            $allowed = $by === 'buyer' ? ['diproses'] : ['diproses', 'dikemas'];
            if (! in_array($order->status, $allowed, true)) {
                return false;
            }

            foreach ($order->items as $item) {
                if ($item->product_id) {
                    Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                }
            }

            $order->update([
                'status'       => 'dibatalkan',
                'cancelled_at' => now(),
                'cancelled_by' => $by,
            ]);

            $this->refresh();

            return true;
        });
    }
}
