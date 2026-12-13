<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\RestockRequest;
use App\Notifications\ProductRestocked;
use Illuminate\Support\Facades\Auth;

class RestockController extends Controller
{
    private function baseQuery()
    {
        return RestockRequest::whereHas('product', function ($query) {
            $query->where('user_id', Auth::id());
        });
    }

    public function index()
    {
        $requests = $this->baseQuery()
            ->with(['product', 'buyer'])
            ->latest()
            ->get();

        $pendingCount = $requests->whereNull('notified_at')->count();

        return view('partner.restock.index', compact(
            'requests',
            'pendingCount'
        ));
    }

    public function send($id)
    {
        $r = $this->baseQuery()
            ->with(['product', 'buyer'])
            ->findOrFail($id);

        if ($r->product->stock <= 0) {
            return back()->withErrors([
                'restock' => 'Tambah stok "' . $r->product->name . '" dulu sebelum mengirim notifikasi.'
            ]);
        }

        $r->buyer->notify(new ProductRestocked($r->product));

        $r->update([
            'notified_at' => now()
        ]);

        return back()->with(
            'status',
            'Notifikasi terkirim ke ' . $r->buyer->name . '.'
        );
    }

    public function sendAll()
    {
        $sent = 0;

        $this->baseQuery()
            ->whereNull('notified_at')
            ->with(['product', 'buyer'])
            ->get()
            ->each(function ($r) use (&$sent) {
                if ($r->product->stock > 0) {
                    $r->buyer->notify(
                        new ProductRestocked($r->product)
                    );

                    $r->update([
                        'notified_at' => now()
                    ]);

                    $sent++;
                }
            });

        return back()->with(
            'status',
            $sent . ' notifikasi terkirim. Produk yang stoknya masih 0 dilewati.'
        );
    }
}
