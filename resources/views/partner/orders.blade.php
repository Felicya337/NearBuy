@extends('layouts.partner')

@section('title', 'Pesanan | NearBuy')

@section('content')
    @php
        $tabs = ['semua' => 'Semua'] + \App\Models\Order::STATUS;
        $nextLabel = [
            'diproses' => 'Mulai Kemas',
            'dikemas' => 'Tandai Siap Diambil',
            'siap_diambil' => 'Selesaikan Pesanan',
        ];

        $todayStats = [
            ['label' => 'Pesanan hari ini', 'value' => $today->count(), 'color' => 'bg-blue-50 text-blue-600'],
            [
                'label' => 'Perlu diproses',
                'value' => $today->where('status', 'diproses')->count(),
                'color' => 'bg-amber-50 text-amber-600',
            ],
            [
                'label' => 'Siap diambil',
                'value' => $today->where('status', 'siap_diambil')->count(),
                'color' => 'bg-violet-50 text-violet-600',
            ],
            [
                'label' => 'Selesai',
                'value' => $today->where('status', 'selesai')->count(),
                'color' => 'bg-emerald-50 text-emerald-600',
            ],
        ];
    @endphp

    {{-- Header --}}
    <div>
        <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Pesanan</h1>
        <p class="mt-2 text-slate-500">Pesanan pick-up dari pembeli. Setiap perubahan status otomatis dikabarkan lewat chat.
        </p>
    </div>

    @if ($errors->any())
        <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- PESANAN HARI INI --}}
    <section class="mt-8 rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm sm:p-6">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-bold text-slate-900">Pesanan Hari Ini</h2>
            <span class="text-xs text-slate-400">{{ now()->translatedFormat('d M Y') }}</span>
        </div>

        <div class="mt-4 grid grid-cols-2 gap-3 lg:grid-cols-4">
            @foreach ($todayStats as $s)
                <div class="rounded-xl border border-slate-100 bg-slate-50/60 p-4">
                    <span
                        class="inline-grid size-9 place-items-center rounded-lg text-sm font-extrabold {{ $s['color'] }}">{{ $s['value'] }}</span>
                    <p class="mt-2 text-xs font-medium text-slate-500">{{ $s['label'] }}</p>
                </div>
            @endforeach
        </div>

        @if ($today->isEmpty())
            <p class="mt-4 text-sm text-slate-500">Belum ada pesanan masuk hari ini.</p>
        @else
            <ul class="mt-4 divide-y divide-slate-100">
                @foreach ($today->take(5) as $t)
                    <li class="flex flex-wrap items-center justify-between gap-2 py-3 text-sm">
                        <span class="min-w-0 text-slate-700">
                            <span class="font-semibold text-slate-900">#{{ $t->code }}</span>
                            <span class="text-slate-400"> · </span>{{ $t->buyer->name }}
                        </span>
                        <x-order-badge :status="$t->status" />
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    {{-- TAB STATUS --}}
    <div class="mt-8 flex gap-2 overflow-x-auto pb-1">
        @foreach ($tabs as $key => $label)
            @php $n = $key === 'semua' ? $counts->sum() : ($counts[$key] ?? 0); @endphp
            <a href="{{ route('partner.orders', $key === 'semua' ? [] : ['tab' => $key]) }}"
                class="shrink-0 rounded-full px-4 py-2 text-sm font-semibold transition {{ $tab === $key ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:ring-blue-300' }}">
                {{ $label }} <span class="ml-1 text-xs opacity-80">{{ $n }}</span>
            </a>
        @endforeach
    </div>

    {{-- DAFTAR PESANAN --}}
    @if ($orders->isEmpty())
        <div
            class="mt-6 grid place-items-center rounded-2xl border border-dashed border-blue-200 bg-white px-6 py-20 text-center">
            <span class="grid size-14 place-items-center rounded-2xl bg-blue-50 text-2xl">🧾</span>
            <p class="mt-4 font-semibold text-slate-800">Belum ada pesanan</p>
            <p class="mt-1 text-sm text-slate-500">Pesanan dari pembeli akan muncul di sini dan di chat.</p>
        </div>
    @else
        <div class="mt-6 grid gap-4 2xl:grid-cols-2">
            @foreach ($orders as $order)
                <article class="rounded-2xl border border-slate-200/70 bg-white p-4 shadow-sm sm:p-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex min-w-0 items-center gap-3">
                            <span
                                class="grid size-10 shrink-0 place-items-center rounded-full bg-blue-50 text-sm font-bold text-blue-700">
                                {{ mb_strtoupper(mb_substr($order->buyer->name, 0, 1)) }}
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-slate-900">{{ $order->buyer->name }}</p>
                                <p class="text-xs text-slate-400">{{ $order->code }} ·
                                    {{ $order->created_at->translatedFormat('d M Y, H.i') }}</p>
                            </div>
                        </div>
                        <x-order-badge :status="$order->status" />
                    </div>

                    <ul class="mt-4 divide-y divide-slate-100 rounded-xl bg-slate-50/70 px-4">
                        @foreach ($order->items as $i)
                            <li class="flex items-start justify-between gap-3 py-3 text-sm">
                                <span class="min-w-0 text-slate-700">{{ $i->name }}
                                    <span class="text-slate-400">× {{ $i->quantity }}</span></span>
                                <span class="shrink-0 font-semibold text-slate-800">Rp
                                    {{ number_format($i->price * $i->quantity, 0, ',', '.') }}</span>
                            </li>
                        @endforeach
                    </ul>

                    @if ($order->note)
                        <p class="mt-3 rounded-xl bg-amber-50 px-4 py-2.5 text-sm text-amber-900">
                            <span class="font-semibold">Catatan pembeli:</span> {{ $order->note }}
                        </p>
                    @endif

                    <div class="mt-4 flex items-baseline justify-between">
                        <span class="text-sm text-slate-500">Total · bayar di toko</span>
                        <span class="text-lg font-extrabold text-blue-700">Rp
                            {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>

                    <div class="mt-4 flex flex-wrap gap-2">
                        @if (isset($nextLabel[$order->status]))
                            <form method="POST" action="{{ route('partner.orders.update', $order) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="action" value="next">
                                <button type="submit"
                                    class="rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">
                                    {{ $nextLabel[$order->status] }}
                                </button>
                            </form>
                        @endif

                        @if ($convs->has($order->buyer_id))
                            <a href="{{ route('partner.chat', ['c' => $convs[$order->buyer_id]]) }}"
                                class="inline-flex items-center rounded-xl border border-blue-200 px-4 py-2.5 text-sm font-semibold text-blue-700 transition hover:border-blue-600 hover:bg-blue-600 hover:text-white">Chat</a>
                        @endif

                        @if (in_array($order->status, ['diproses', 'dikemas']))
                            <form method="POST" action="{{ route('partner.orders.update', $order) }}"
                                onsubmit="return confirm('Batalkan pesanan {{ $order->code }}? Stok akan dikembalikan.')">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="action" value="cancel">
                                <button type="submit"
                                    class="rounded-xl border border-red-200 px-4 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50">Batalkan</button>
                            </form>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif
@endsection
