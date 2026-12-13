<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Product;
use App\Models\RestockRequest;
use App\Models\User;
use Illuminate\Http\Request;

class BuyerStoreController extends Controller
{
    public function show(Request $request, $id)
    {
        // Mengambil data toko partner
        $store = User::where('role', 'partner')
            ->withCount('products')
            ->findOrFail($id);

        // Mengambil kata kunci pencarian
        $q = trim((string) $request->query('q', ''));

        // Mengambil produk milik toko
        // Produk yang masih tersedia ditampilkan lebih dahulu
        $products = Product::where('user_id', $store->id)
            ->where('is_available', true)
            ->when(
                $q !== '',
                fn($x) => $x->where(
                    'name',
                    'like',
                    '%' . addcslashes($q, '\\%_') . '%'
                )
            )
            ->orderByRaw('stock > 0 DESC')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        // Mengambil ID produk yang sedang diminta restock
        // oleh pembeli yang sedang login
        $requestedProductIds = RestockRequest::where(
            'buyer_id',
            $request->user()->id
        )
            ->whereNull('notified_at')
            ->whereIn(
                'product_id',
                collect($products->items())->pluck('id')
            )
            ->pluck('product_id')
            ->map(fn($id) => (int) $id)
            ->all();

        // Menghitung chat yang belum dibaca
        $unreadChat = Message::whereNull('read_at')
            ->where('sender_id', '!=', $request->user()->id)
            ->whereHas(
                'conversation',
                fn($c) => $c->where(
                    'buyer_id',
                    $request->user()->id
                )
            )
            ->count();

        // Mengirim semua data ke halaman detail toko
        return view('buyer.stores.show', compact(
            'store',
            'products',
            'q',
            'unreadChat',
            'requestedProductIds'
        ));
    }
}
