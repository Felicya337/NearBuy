<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use App\Services\OrderChat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BuyerOrderController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'semua');

        $orders = Order::with(['items', 'partner:id,name,store_name'])
            ->where('buyer_id', $request->user()->id)
            ->when($tab === 'berjalan', fn($q) => $q->whereIn('status', ['diproses', 'dikemas', 'siap_diambil']))
            ->when($tab === 'selesai', fn($q) => $q->where('status', 'selesai'))
            ->when($tab === 'dibatalkan', fn($q) => $q->where('status', 'dibatalkan'))
            ->latest()
            ->get();

        return view('buyer.orders', compact('orders', 'tab'));
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'items'   => ['required', 'array', 'min:1'],
            'items.*' => ['integer'],
            'note'    => ['nullable', 'array'],
            'note.*'  => ['nullable', 'string', 'max:300'],
        ], [
            'items.required' => 'Pilih minimal satu produk untuk dipesan.',
            'items.min'      => 'Pilih minimal satu produk untuk dipesan.',
        ]);

        $orders = DB::transaction(function () use ($user, $data) {
            $cart = CartItem::where('user_id', $user->id)
                ->whereIn('id', $data['items'])
                ->get();

            if ($cart->isEmpty()) {
                throw ValidationException::withMessages(['items' => 'Produk yang dipilih tidak ada di keranjang.']);
            }

            // Kunci baris produk supaya stok tidak diperebutkan pembeli lain
            $products = Product::whereIn('id', $cart->pluck('product_id'))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($cart as $c) {
                $p = $products[$c->product_id];
                if (! $p->is_available || $p->stock < $c->quantity) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$p->name} tidak mencukupi (tersisa {$p->stock}). Kurangi jumlahnya dulu.",
                    ]);
                }
            }

            $created = collect();

            // Satu pesanan per toko
            foreach ($cart->groupBy(fn($c) => $products[$c->product_id]->user_id) as $partnerId => $rows) {
                $subtotal = $rows->sum(fn($c) => (int) round($products[$c->product_id]->price) * $c->quantity);
                $note     = trim($data['note'][$partnerId] ?? '');

                $order = Order::create([
                    'buyer_id'   => $user->id,
                    'partner_id' => $partnerId,
                    'status'     => 'diproses',
                    'subtotal'   => $subtotal,
                    'note'       => $note ?: null,
                ]);
                $order->update(['code' => 'NB-' . (1000 + $order->id)]);

                foreach ($rows as $c) {
                    $p = $products[$c->product_id];

                    $order->items()->create([
                        'product_id' => $p->id,
                        'name'       => $p->name,
                        'price'      => (int) round($p->price),
                        'quantity'   => $c->quantity,
                    ]);

                    $p->decrement('stock', $c->quantity);
                }

                OrderChat::created($order->load('items'), $note ?: null);
                $created->push($order);
            }

            CartItem::whereIn('id', $cart->pluck('id'))->delete();

            return $created;
        });

        $codes = $orders->pluck('code')->implode(', ');

        return redirect()
            ->route('buyer.orders')
            ->with('status', "Pesanan {$codes} berhasil dibuat. Toko sudah dikabari lewat chat, silakan ambil pesanan di toko.");
    }

    public function cancel(Request $request, Order $order)
    {
        abort_unless($order->buyer_id === $request->user()->id, 403);

        if ($order->cancel('buyer')) {
            OrderChat::cancelled($order, 'buyer');

            return back()->with('status', "Pesanan {$order->code} dibatalkan.");
        }

        return back()->withErrors([
            'order' => 'Pesanan ini sudah dikemas oleh toko sehingga tidak bisa dibatalkan. Hubungi penjual lewat chat.',
        ]);
    }
}
