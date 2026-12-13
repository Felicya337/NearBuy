@extends('layouts.buyer')

@section('title', 'Pesanan Saya | NearBuy')

@section('content')
    @php
        $tabs = ['semua' => 'Semua', 'berjalan' => 'Berjalan', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'];
        $steps = [
            'diproses' => 'Diproses',
            'dikemas' => 'Dikemas',
            'siap_diambil' => 'Siap diambil',
            'selesai' => 'Selesai',
        ];
    @endphp

    <div class="mx-auto w-full max-w-[92rem] px-4 py-8 sm:px-6 lg:px-10">

        @if (session('status'))
            <div class="mb-6 rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-900">
                {{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                {{ $errors->first() }}</div>
        @endif

        <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Pesanan Saya</h1>
        <p class="mt-2 text-slate-500">Pantau status pesanan dan batalkan sebelum toko mengemasnya.</p>

        <div class="mt-6 flex gap-2 overflow-x-auto pb-1">
            @foreach ($tabs as $key => $label)
                <a href="{{ route('buyer.orders', $key === 'semua' ? [] : ['tab' => $key]) }}"
                    class="shrink-0 rounded-full px-4 py-2 text-sm font-semibold transition {{ $tab === $key ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:ring-blue-300' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        @if ($orders->isEmpty())
            <div
                class="mt-6 grid place-items-center rounded-2xl border border-dashed border-blue-200 bg-white px-6 py-16 text-center">
                <span class="grid size-14 place-items-center rounded-2xl bg-blue-50 text-2xl">🧾</span>
                <p class="mt-4 font-semibold text-slate-800">Belum ada pesanan</p>
                <a href="{{ route('buyer.dashboard') }}"
                    class="mt-3 text-sm font-semibold text-blue-700 hover:underline">Mulai belanja</a>
            </div>
        @else
            <div class="mt-6 grid gap-4 xl:grid-cols-2">
                @foreach ($orders as $order)
                    @php
                        $storeName = $order->partner->store_name ?: $order->partner->name;
                        $idx = array_search($order->status, array_keys($steps));
                    @endphp

                    <article class="rounded-2xl border border-slate-200/70 bg-white p-4 shadow-sm sm:p-5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-slate-900">{{ $storeName }}</p>
                                <p class="text-xs text-slate-400">{{ $order->code }} ·
                                    {{ $order->created_at->translatedFormat('d M Y, H.i') }}</p>
                            </div>
                            <x-order-badge :status="$order->status" />
                        </div>

                        @if ($order->status !== 'dibatalkan')
                            <ol class="mt-4 flex items-center">
                                @foreach ($steps as $key => $label)
                                    @php $done = $loop->index <= $idx; @endphp
                                    <li class="flex items-center {{ $loop->last ? '' : 'flex-1' }}">
                                        <span
                                            class="grid size-6 shrink-0 place-items-center rounded-full text-[11px] font-bold {{ $done ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-400' }}">{{ $done ? '✓' : $loop->iteration }}</span>
                                        <span
                                            class="ml-2 hidden text-xs sm:inline {{ $done ? 'font-semibold text-slate-700' : 'text-slate-400' }}">{{ $label }}</span>
                                        @unless ($loop->last)
                                            <span
                                                class="mx-2 h-px flex-1 {{ $loop->index < $idx ? 'bg-blue-600' : 'bg-slate-200' }}"></span>
                                        @endunless
                                    </li>
                                @endforeach
                            </ol>
                        @endif

                        <ul class="mt-4 divide-y divide-slate-100 rounded-xl bg-slate-50/70 px-4">
                            @foreach ($order->items as $i)
                                <li class="flex items-start justify-between gap-3 py-3 text-sm">
                                    <span class="min-w-0 text-slate-700">{{ $i->name }} <span class="text-slate-400">×
                                            {{ $i->quantity }}</span></span>
                                    <span class="shrink-0 font-semibold text-slate-800">Rp
                                        {{ number_format($i->price * $i->quantity, 0, ',', '.') }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <div class="mt-4 flex items-baseline justify-between">
                            <span class="text-sm text-slate-500">Total · ambil di toko</span>
                            <span class="text-lg font-extrabold text-blue-700">Rp
                                {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                        </div>

                        @if ($order->status === 'siap_diambil')
                            <p class="mt-3 rounded-xl bg-blue-50 px-4 py-2.5 text-sm font-medium text-blue-800">
                                Pesanan sudah siap. Silakan ambil di toko dan tunjukkan kode {{ $order->code }}.
                            </p>
                        @endif

                        <div class="mt-4 flex flex-wrap gap-2">
                            <a href="{{ route('buyer.chat.start', $order->partner_id) }}"
                                class="inline-flex items-center rounded-xl border border-blue-200 px-4 py-2.5 text-sm font-semibold text-blue-700 transition hover:border-blue-600 hover:bg-blue-600 hover:text-white">Chat
                                Toko</a>

                            @if ($order->canBeCancelledByBuyer())
                                <form method="POST" action="{{ route('buyer.orders.cancel', $order) }}"
                                    onsubmit="return confirm('Batalkan pesanan {{ $order->code }}?')">
                                    @csrf
                                    <button type="submit"
                                        class="rounded-xl border border-red-200 px-4 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50">Batalkan
                                        Pesanan</button>
                                </form>
                            @elseif (in_array($order->status, ['dikemas', 'siap_diambil']))
                                <span class="self-center text-xs text-slate-400">Tidak bisa dibatalkan, toko sudah
                                    mengemas.</span>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
@endsection
