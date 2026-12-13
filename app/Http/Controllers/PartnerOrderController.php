<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Order;
use App\Services\OrderChat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PartnerOrderController extends Controller
{
    private const NEXT = [
        'diproses'     => 'dikemas',
        'dikemas'      => 'siap_diambil',
        'siap_diambil' => 'selesai',
    ];

    public function index(Request $request)
    {
        $user = $request->user();
        $tab  = $request->query('tab', 'semua');

        $counts = Order::where('partner_id', $user->id)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // Pesanan yang masuk hari ini
        $today = Order::with('buyer:id,name')
            ->where('partner_id', $user->id)
            ->whereDate('created_at', today())
            ->latest()
            ->get();

        $orders = Order::with(['items', 'buyer:id,name'])
            ->where('partner_id', $user->id)
            ->when(isset(Order::STATUS[$tab]), fn($q) => $q->where('status', $tab))
            ->latest()
            ->get();

        // buyer_id => conversation_id, untuk tombol "Chat"
        $convs = Conversation::where('partner_id', $user->id)->pluck('id', 'buyer_id');

        return view('partner.orders', compact('orders', 'today', 'tab', 'counts', 'convs'));
    }

    public function update(Request $request, Order $order)
    {
        abort_unless($order->partner_id === $request->user()->id, 403);

        $action = $request->validate(['action' => ['required', 'in:next,cancel']])['action'];

        if ($action === 'cancel') {
            if ($order->cancel('partner')) {
                OrderChat::cancelled($order, 'partner');

                return back()->with('status', "Pesanan {$order->code} dibatalkan dan stok dikembalikan.");
            }

            return back()->withErrors(['order' => 'Pesanan ini sudah tidak bisa dibatalkan.']);
        }

        $updated = DB::transaction(function () use ($order) {
            $o    = Order::whereKey($order->id)->lockForUpdate()->first();
            $next = self::NEXT[$o->status] ?? null;

            if (! $next) {
                return null;
            }

            $o->update(['status' => $next]);

            return $o;
        });

        if (! $updated) {
            return back()->withErrors(['order' => 'Status pesanan ini sudah tidak bisa diubah.']);
        }

        OrderChat::status($updated);

        return back()->with('status', "Pesanan {$updated->code} sekarang: " . Order::STATUS[$updated->status] . '.');
    }
}
