<?php

namespace App\Services;

use App\Models\Conversation;
use App\Models\Order;

class OrderChat
{
    /** Pesanan baru: ringkasan dari pembeli + balasan otomatis dari toko. */
    public static function created(Order $order, ?string $note): void
    {
        $lines = $order->items
            ->map(fn($i) => "• {$i->name} × {$i->quantity}")
            ->implode("\n");

        $text = "Halo, saya membuat pesanan {$order->code}:\n{$lines}\n"
            . 'Total: ' . self::rp($order->subtotal) . ' (ambil di toko)';

        if ($note) {
            $text .= "\nCatatan: {$note}";
        }

        self::post($order, $order->buyer_id, $text);

        self::post(
            $order,
            $order->partner_id,
            "Terima kasih telah melakukan pemesanan di toko kami 🙏\n"
                . "Pesanan {$order->code} sedang kami proses. Kami kabari lagi di sini saat sudah siap diambil."
        );
    }

    /** Status berubah oleh mitra. */
    public static function status(Order $order): void
    {
        $text = match ($order->status) {
            'dikemas'      => "Pesanan {$order->code} sedang kami kemas.",
            'siap_diambil' => "Pesanan {$order->code} sudah siap diambil di toko. "
                . 'Total yang dibayar saat pengambilan: ' . self::rp($order->subtotal) . '.',
            'selesai'      => "Pesanan {$order->code} sudah selesai. Terima kasih sudah berbelanja! 😊",
            default        => null,
        };

        if ($text) {
            self::post($order, $order->partner_id, $text);
        }
    }

    public static function cancelled(Order $order, string $by): void
    {
        if ($by === 'buyer') {
            self::post($order, $order->buyer_id, "Saya membatalkan pesanan {$order->code}.");
        } else {
            self::post($order, $order->partner_id, "Mohon maaf, pesanan {$order->code} dibatalkan oleh toko.");
        }
    }

    private static function post(Order $order, int $senderId, string $body): void
    {
        $conversation = Conversation::firstOrCreate([
            'buyer_id'   => $order->buyer_id,
            'partner_id' => $order->partner_id,
        ]);

        $conversation->messages()->create([
            'sender_id' => $senderId,
            'body'      => $body,
        ]);

        $conversation->update(['last_message_at' => now()]);
    }

    private static function rp($n): string
    {
        return 'Rp ' . number_format((int) $n, 0, ',', '.');
    }
}
