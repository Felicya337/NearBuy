<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\RestockRequest;
use Illuminate\Support\Facades\Auth;

class RestockRequestController extends Controller
{
    public function store(Product $product)
    {
        if ($product->stock > 0) {
            return back()->withErrors(['restock' => 'Produk ini masih tersedia.']);
        }

        RestockRequest::updateOrCreate(
            ['product_id' => $product->id, 'buyer_id' => Auth::id()],
            ['notified_at' => null]
        );

        return back()->with('status', 'Permintaan restock terkirim ke penjual.');
    }

    public function notifications()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $notifications = $user->notifications()->latest()->paginate(15);

        $user->unreadNotifications->markAsRead();

        return view('buyer.notifications', compact('notifications'));
    }
}
