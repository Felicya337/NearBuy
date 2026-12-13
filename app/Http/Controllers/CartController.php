<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $items = CartItem::with('product.user:id,name,store_name')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('buyer.cart', [
            'groups'    => $items->groupBy(fn($i) => $i->product->user_id),
            'preselect' => $request->integer('pilih'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity'   => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        $product = Product::findOrFail($data['product_id']);

        if (! $product->is_available || $product->stock < 1) {
            return back()->withErrors(['stock' => "{$product->name} sedang tidak tersedia."]);
        }

        $item = CartItem::firstOrNew([
            'user_id'    => $request->user()->id,
            'product_id' => $product->id,
        ]);

        // Total di keranjang tidak boleh melebihi stok
        $item->quantity = min(($item->quantity ?? 0) + $data['quantity'], $product->stock);
        $item->save();

        if ($request->boolean('buy_now')) {
            return redirect()->route('buyer.cart', ['pilih' => $item->id]);
        }

        return back()->with('status', "{$product->name} ditambahkan ke keranjang.");
    }

    public function update(Request $request, CartItem $item)
    {
        abort_unless($item->user_id === $request->user()->id, 403);

        $data  = $request->validate(['quantity' => ['required', 'integer', 'min:1']]);
        $stock = (int) $item->product->stock;

        $item->update(['quantity' => max(1, min($data['quantity'], $stock))]);

        return response()->json(['quantity' => $item->quantity, 'stock' => $stock]);
    }

    public function destroy(Request $request, CartItem $item)
    {
        abort_unless($item->user_id === $request->user()->id, 403);

        $item->delete();

        return response()->json(['ok' => true]);
    }
}
