<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class BuyerHomeController extends Controller
{
    public function index(Request $request)
    {
        $user    = $request->user();
        $q       = trim((string) $request->query('q', ''));
        $storeId = $request->integer('toko') ?: null;

        // Toko: cocokkan nama toko atau nama produk
        $stores = User::where('role', 'partner')
            ->withCount('products')
            ->when($q !== '', fn($query) => $query->where(function ($w) use ($q) {
                $w->where('store_name', 'like', "%{$q}%")
                    ->orWhere('name', 'like', "%{$q}%")
                    ->orWhereHas('products', fn($p) => $p->where('name', 'like', "%{$q}%"));
            }))
            ->orderBy('store_name')
            ->limit(12)
            ->get();

        $activeStore = $storeId
            ? User::where('role', 'partner')->find($storeId)
            : null;

        // Produk: hanya yang tersedia
        $products = Product::with('user:id,name,store_name')
            ->where('is_available', true)
            ->where('stock', '>', 0)
            ->when($activeStore, fn($x) => $x->where('user_id', $activeStore->id))
            ->when($q !== '', fn($x) => $x->where('name', 'like', "%{$q}%"))
            ->latest()
            ->limit(12)
            ->get();

        $unreadChat = Message::whereNull('read_at')
            ->where('sender_id', '!=', $user->id)
            ->whereHas('conversation', fn($c) => $c->where('buyer_id', $user->id))
            ->count();

        return view('buyer.dashboard', compact('stores', 'products', 'activeStore', 'unreadChat', 'q'));
    }
}
