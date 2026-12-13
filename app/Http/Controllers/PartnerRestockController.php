<?php

namespace App\Http\Controllers;

use App\Models\RestockRequest;
use Illuminate\Http\Request;

class PartnerRestockController extends Controller
{
    public function index(Request $request)
    {
        $requests = $this->mine($request)
            ->with(['product', 'buyer'])
            ->latest()
            ->get();

        $pendingCount = $requests->whereNull('notified_at')->count();

        return view('partner.restock.index', compact('requests', 'pendingCount'));
    }

    public function send(Request $request, int $id)
    {
        $item = $this->mine($request)->with(['product', 'buyer'])->findOrFail($id);

        if (! $item->notified_at) {
            $item->update(['notified_at' => now()]);
            // TODO: kirim notifikasi sungguhan ke $item->buyer (email / notifikasi di aplikasi)
        }

        return back()->with('status', 'Notifikasi restock dikirim ke ' . $item->buyer->name . '.');
    }

    public function sendAll(Request $request)
    {
        $pending = $this->mine($request)->whereNull('notified_at');

        $count = (clone $pending)->count();

        if ($count === 0) {
            return back()->with('status', 'Semua notifikasi sudah terkirim.');
        }

        $pending->update(['notified_at' => now()]);
        // TODO: kirim notifikasi sungguhan ke semua pembeli terkait

        return back()->with('status', $count . ' notifikasi restock berhasil dikirim.');
    }

    /** Hanya permintaan untuk produk milik mitra yang sedang login. */
    private function mine(Request $request)
    {
        $userId = $request->user()->id;

        return RestockRequest::whereHas('product', fn($q) => $q->where('user_id', $userId));
    }
}
