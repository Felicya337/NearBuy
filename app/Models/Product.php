<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'description',
        'image',
        'price',
        'stock',
        'is_available',
        'stockout_count',
        'last_stockout_at',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'last_stockout_at' => 'datetime',
        'stockout_count' => 'integer',
    ];

    protected static function booted(): void
    {
        static::updating(function (Product $product) {
            if (
                $product->isDirty('stock') &&
                $product->getOriginal('stock') > 0 &&
                $product->stock <= 0
            ) {
                $product->stockout_count = ($product->stockout_count ?? 0) + 1;
                $product->last_stockout_at = now();
            }
        });
    }

    // Relasi ke pemilik produk (partner)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke permintaan restock dari pembeli
    public function restockRequests()
    {
        return $this->hasMany(RestockRequest::class);
    }
}
