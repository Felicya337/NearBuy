<?php

namespace App\Providers;

use App\Models\CartItem; // <-- sesuaikan dengan nama model keranjang Anda
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Kirim jumlah produk di keranjang ke layout pembeli (navbar)
        View::composer('layouts.buyer', function ($view) {
            $cartCount = 0;

            if (Auth::check()) {
                // Jumlah baris produk di keranjang (bukan total qty)
                $cartCount = CartItem::where('user_id', Auth::id())->count();
            }

            $view->with('cartCount', $cartCount);
        });
    }
}
