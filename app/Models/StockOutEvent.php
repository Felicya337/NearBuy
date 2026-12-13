<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockOutEvent extends Model
{
    public $timestamps = false;
    protected $fillable = ['product_id', 'user_id', 'occurred_at'];
    protected $casts = ['occurred_at' => 'datetime'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
