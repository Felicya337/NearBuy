@extends('layouts.buyer')

@section('title', $product->name . ' | NearBuy')

@section('content')
    @php
        $store = $product->user;
        $storeName = $store->store_name ?: $store->name;
        $inStock = $product->is_available && $product->stock > 0;
    @endphp

    <div class="mx-auto w-full max-w-[92rem] px-4 py-6 sm:px-6 sm:py-10 lg:px-10">

        @if (session('status'))
            <div class="mb-6 rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-900">
                {{ session('status') }}
                <a href="{{ route('buyer.cart') }}" class="ml-1 font-semibold underline">Lihat keranjang</a>
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                {{ $errors->first() }}
            </div>
        @endif

        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('buyer.dashboard') }}"
            class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-blue-700">← Kembali</a>

        <div class="mt-5 grid gap-6 lg:grid-cols-2 lg:gap-10">
            <div
                class="grid aspect-square place-items-center overflow-hidden rounded-2xl border border-slate-200/70 bg-blue-50/70 text-6xl shadow-sm">
                @if (!empty($product->image))
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                        class="size-full object-cover">
                @else
                    📦
                @endif
            </div>

            <div class="min-w-0">
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">{{ $product->name }}</h1>
                <p class="mt-3 text-2xl font-extrabold text-blue-700 sm:text-3xl">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </p>

                <div class="mt-3 flex flex-wrap items-center gap-2">
                    @if ($inStock)
                        <span
                            class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-100">Stok
                            {{ $product->stock }}</span>
                    @else
                        <span
                            class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-500 ring-1 ring-slate-200">Stok
                            habis</span>
                    @endif
                    <span
                        class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700 ring-1 ring-blue-100">Ambil
                        di toko (pick-up)</span>
                </div>

                @if (!empty($product->description))
                    <div class="mt-5">
                        <p class="text-sm font-semibold text-slate-700">Deskripsi</p>
                        <p class="mt-1 whitespace-pre-line text-sm leading-relaxed text-slate-600">
                            {{ $product->description }}</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('buyer.cart.store') }}" class="mt-6">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <p class="text-sm font-semibold text-slate-700">Jumlah</p>
                    <div class="mt-2 inline-flex items-center rounded-xl border border-slate-200 bg-white">
                        <button type="button" id="q-dec" aria-label="Kurangi"
                            class="grid size-11 place-items-center text-xl text-slate-600 transition hover:text-blue-700 disabled:text-slate-300"
                            @disabled(!$inStock)>−</button>
                        <input id="q-input" name="quantity" type="number" value="1" min="1"
                            max="{{ max(1, $product->stock) }}" inputmode="numeric" @disabled(!$inStock)
                            class="w-14 border-0 bg-transparent text-center text-base font-semibold text-slate-900 outline-none [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none">
                        <button type="button" id="q-inc" aria-label="Tambah"
                            class="grid size-11 place-items-center text-xl text-slate-600 transition hover:text-blue-700 disabled:text-slate-300"
                            @disabled(!$inStock)>+</button>
                    </div>

                    <div class="mt-5 grid gap-3 sm:grid-cols-2">
                        <button type="submit" @disabled(!$inStock)
                            class="inline-flex items-center justify-center rounded-xl border border-blue-200 bg-white px-5 py-3 text-sm font-semibold text-blue-700 transition hover:border-blue-600 hover:bg-blue-600 hover:text-white disabled:cursor-not-allowed disabled:border-slate-200 disabled:text-slate-400 disabled:hover:bg-white">
                            + Keranjang
                        </button>
                        <button type="submit" name="buy_now" value="1" @disabled(!$inStock)
                            class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-slate-200 disabled:text-slate-400 disabled:shadow-none">
                            Beli Sekarang
                        </button>
                    </div>
                </form>

                <div
                    class="mt-8 flex flex-wrap items-center gap-4 rounded-2xl border border-slate-200/70 bg-white p-4 shadow-sm">
                    <span
                        class="grid size-14 shrink-0 place-items-center rounded-2xl bg-blue-50 text-lg font-extrabold text-blue-700">
                        {{ mb_strtoupper(mb_substr($storeName, 0, 1)) }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <a href="{{ route('buyer.stores.show', $store->id) }}"
                            class="block truncate font-bold text-slate-900 hover:text-blue-700">{{ $storeName }}</a>
                        <p class="text-xs text-slate-500">Penjual</p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('buyer.chat.start', $store->id) }}"
                            class="rounded-xl border border-blue-200 px-4 py-2.5 text-sm font-semibold text-blue-700 transition hover:border-blue-600 hover:bg-blue-600 hover:text-white">Chat</a>
                        <a href="{{ route('buyer.stores.show', $store->id) }}"
                            class="rounded-xl bg-blue-50 px-4 py-2.5 text-sm font-semibold text-blue-700 transition hover:bg-blue-100">Lihat
                            Toko</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function() {
            const input = document.getElementById('q-input');
            const dec = document.getElementById('q-dec');
            const inc = document.getElementById('q-inc');
            if (!input) return;

            const max = parseInt(input.max, 10) || 1;
            const clamp = () => {
                let v = parseInt(input.value, 10);
                if (isNaN(v) || v < 1) v = 1;
                if (v > max) v = max;
                input.value = v;
            };

            dec.addEventListener('click', () => {
                input.value = (parseInt(input.value, 10) || 1) - 1;
                clamp();
            });
            inc.addEventListener('click', () => {
                input.value = (parseInt(input.value, 10) || 1) + 1;
                clamp();
            });
            input.addEventListener('change', clamp);
        })();
    </script>
@endsection
