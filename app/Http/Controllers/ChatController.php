<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    /** Halaman chat (dipakai pembeli dan mitra). */
    public function index(Request $request)
    {
        $user = $request->user();
        $isPartner = $user->role === 'partner';

        return view($isPartner ? 'partner.chat' : 'buyer.chat', [
            'role'          => $isPartner ? 'partner' : 'buyer',
            'conversations' => $this->summaries($user),
            'activeId'      => $request->integer('c') ?: null,
        ]);
    }

    /** Pembeli memulai chat dengan toko (dipanggil dari halaman toko/produk). */
    public function start(Request $request, User $partner)
    {
        abort_unless($partner->role === 'partner', 404);

        $conversation = Conversation::firstOrCreate([
            'buyer_id'   => $request->user()->id,
            'partner_id' => $partner->id,
        ]);

        return redirect()->route('buyer.chat', ['c' => $conversation->id]);
    }

    /** JSON: daftar percakapan (untuk refresh berkala). */
    public function conversations(Request $request)
    {
        return response()->json([
            'conversations' => $this->summaries($request->user()),
        ]);
    }

    /** JSON: ambil pesan. Tanpa `after` = 50 pesan terakhir. */
    public function messages(Request $request, Conversation $conversation)
    {
        $user = $request->user();
        $this->authorizeConversation($conversation, $user);

        // Pesan dari lawan bicara otomatis ditandai sudah dibaca
        $conversation->messages()
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $after = (int) $request->query('after', 0);

        $messages = $after > 0
            ? $conversation->messages()->where('id', '>', $after)->orderBy('id')->limit(100)->get()
            : $conversation->messages()->latest('id')->limit(50)->get()->reverse()->values();

        // Pesan milik sendiri yang sudah dibaca lawan bicara (untuk centang dua)
        $readUpTo = (int) $conversation->messages()
            ->where('sender_id', $user->id)
            ->whereNotNull('read_at')
            ->max('id');

        return response()->json([
            'messages'   => $messages->map(fn($m) => $this->format($m, $user))->values(),
            'read_up_to' => $readUpTo,
        ]);
    }

    /** JSON: kirim pesan. */
    public function send(Request $request, Conversation $conversation)
    {
        $user = $request->user();
        $this->authorizeConversation($conversation, $user);

        $data = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $message = $conversation->messages()->create([
            'sender_id' => $user->id,
            'body'      => trim($data['body']),
        ]);

        $conversation->update(['last_message_at' => now()]);

        return response()->json(['message' => $this->format($message, $user)], 201);
    }

    /* ---------------------------------------------------------------- */

    private function authorizeConversation(Conversation $conversation, User $user): void
    {
        abort_unless(
            in_array($user->id, [$conversation->buyer_id, $conversation->partner_id], true),
            403
        );
    }

    private function summaries(User $user)
    {
        $column = $user->role === 'partner' ? 'partner_id' : 'buyer_id';

        return Conversation::where($column, $user->id)
            ->with(['buyer:id,name', 'partner:id,name,store_name', 'latestMessage'])
            ->withCount(['messages as unread_count' => fn($q) => $q
                ->where('sender_id', '!=', $user->id)
                ->whereNull('read_at')])
            ->orderByDesc('last_message_at')
            ->orderByDesc('id')
            ->get()
            ->map(function (Conversation $c) use ($user) {
                $name = $user->role === 'partner'
                    ? $c->buyer->name
                    : ($c->partner->store_name ?: $c->partner->name);

                $last = $c->latestMessage;

                return [
                    'id'      => $c->id,
                    'name'    => $name,
                    'initial' => mb_strtoupper(mb_substr($name, 0, 1)),
                    'preview' => $last
                        ? ($last->sender_id === $user->id ? 'Anda: ' : '') . Str::limit($last->body, 45)
                        : 'Belum ada pesan',
                    'time'    => $last ? $this->shortTime($last->created_at) : '',
                    'unread'  => (int) $c->unread_count,
                ];
            })
            ->values();
    }

    private function shortTime(Carbon $date): string
    {
        if ($date->isToday()) {
            return $date->format('H.i');
        }
        if ($date->isYesterday()) {
            return 'Kemarin';
        }

        return $date->translatedFormat('d M');
    }

    private function format(Message $m, User $user): array
    {
        return [
            'id'   => $m->id,
            'mine' => $m->sender_id === $user->id,
            'body' => $m->body,
            'at'   => $m->created_at->toIso8601String(),
            'read' => $m->read_at !== null,
        ];
    }
}
