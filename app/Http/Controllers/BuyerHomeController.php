<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class BuyerHomeController extends Controller
{
    /** Kata umum yang diabaikan jika masih ada kata kunci lain ("toko beras" -> "beras"). */
    private const STOPWORDS = ['toko', 'warung', 'kios', 'kedai', 'di', 'dan'];

    public function index(Request $request)
    {
        $user    = $request->user();
        $q       = trim((string) $request->query('q', ''));
        $storeId = $request->integer('toko') ?: null;
        $terms   = $this->searchTerms($q);

        // ---- TOKO: nama toko / nama pemilik / nama produk yang dijual ----
        $stores = User::where('role', 'partner')
            ->withCount('products')
            ->when($terms, function ($query) use ($terms) {
                foreach ($terms as $term) {
                    $like = $this->like($term);
                    $query->where(function ($w) use ($like) {
                        $w->where('store_name', 'like', $like)
                            ->orWhere('name', 'like', $like)
                            ->orWhereHas('products', fn($p) => $p
                                ->where('name', 'like', $like)
                                ->where('is_available', true)
                                ->where('stock', '>', 0));
                    });
                }
            })
            ->orderBy('store_name')
            ->limit(12)
            ->get();

        $activeStore = $storeId
            ? User::where('role', 'partner')->find($storeId)
            : null;

        // ---- PRODUK: nama produk ATAU nama toko pemiliknya ----
        $products = Product::with('user:id,name,store_name')
            ->where('is_available', true)
            ->where('stock', '>', 0)
            ->when($activeStore, fn($x) => $x->where('user_id', $activeStore->id))
            ->when($terms, function ($x) use ($terms) {
                foreach ($terms as $term) {
                    $like = $this->like($term);
                    $x->where(function ($w) use ($like) {
                        $w->where('name', 'like', $like)
                            ->orWhereHas('user', fn($u) => $u
                                ->where('store_name', 'like', $like)
                                ->orWhere('name', 'like', $like));
                    });
                }
            })
            ->latest()
            ->limit($q !== '' ? 24 : 12)
            ->get();

        $unreadChat = Message::whereNull('read_at')
            ->where('sender_id', '!=', $user->id)
            ->whereHas('conversation', fn($c) => $c->where('buyer_id', $user->id))
            ->count();

        return view('buyer.dashboard', compact('stores', 'products', 'activeStore', 'unreadChat', 'q'));
    }

    /** Pecah kalimat pencarian jadi kata-kata (maks. 5), buang kata umum. */
    private function searchTerms(string $q): array
    {
        $words = preg_split('/\s+/u', mb_strtolower($q), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $words = array_slice(array_values(array_unique($words)), 0, 5);

        $meaningful = array_values(array_filter(
            $words,
            fn($w) => ! in_array($w, self::STOPWORDS, true)
        ));

        return $meaningful ?: $words;
    }

    /** Pola LIKE yang aman dari karakter % dan _ buatan pengguna. */
    private function like(string $term): string
    {
        return '%' . addcslashes($term, '\\%_') . '%';
    }
}
