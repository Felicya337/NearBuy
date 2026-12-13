@extends('layouts.buyer')

@section('title', ($store->store_name ?: $store->name) . ' | NearBuy')

@section('content')
    @php
        $storeName = $store->store_name ?: $store->name;
        $isOpen = $store->is_open ?? true;
    @endphp

    <div class="mx-auto w-full max-w-[92rem] px-4 py-6 sm:px-6 sm:py-10 lg:px-10">

        @if (session('status'))
            <div class="mb-6 rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-900">
                {{ session('status') }}
                <a href="{{ route('buyer.cart') }}" class="ml-1 font-semibold underline">
                    Lihat keranjang
                </a>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                {{ $errors->first() }}
            </div>
        @endif

        <a href="{{ route('buyer.dashboard') }}"
            class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-blue-700">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                class="size-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali
        </a>

        <div class="mt-5 w-full max-w-[70rem]">

            {{-- Profil toko --}}
            <section
                class="flex flex-col gap-4 rounded-2xl border border-slate-200/70 bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-6">

                <div class="flex min-w-0 flex-1 items-center gap-4">
                    <span
                        class="grid size-16 shrink-0 place-items-center rounded-2xl bg-blue-50 text-2xl font-extrabold text-blue-700 sm:size-20">
                        {{ mb_strtoupper(mb_substr($storeName, 0, 1)) }}
                    </span>

                    <div class="min-w-0">
                        <h1 class="truncate text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">
                            {{ $storeName }}
                        </h1>

                        <p class="mt-0.5 text-sm text-slate-500">
                            {{ $store->products_count }} produk

                            @if (!empty($store->rating))
                                · ★ {{ number_format($store->rating, 1, ',', '.') }}
                            @endif
                        </p>

                        @if (!empty($store->address))
                            <p class="mt-0.5 text-sm text-slate-500">
                                {{ $store->address }}
                            </p>
                        @endif

                        <span
                            class="mt-2 inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold
                            {{ $isOpen ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100' : 'bg-slate-100 text-slate-500 ring-1 ring-slate-200' }}">

                            <span class="size-1.5 rounded-full {{ $isOpen ? 'bg-emerald-500' : 'bg-slate-400' }}">
                            </span>

                            Status Toko: {{ $isOpen ? 'Buka' : 'Tutup' }}
                        </span>
                    </div>
                </div>

                <a href="{{ route('buyer.chat.start', $store->id) }}"
                    class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 sm:shrink-0">
                    Chat Penjual
                </a>
            </section>

            {{-- Cari produk di toko ini --}}
            <form method="GET" action="{{ route('buyer.stores.show', $store->id) }}" role="search"
                class="mt-6 flex w-full gap-2">

                <label for="q" class="sr-only">
                    Cari produk di toko ini
                </label>

                <input id="q" type="search" name="q" value="{{ $q }}"
                    placeholder="Cari produk di {{ $storeName }}…" enterkeyhint="search"
                    class="min-w-0 flex-1 rounded-xl border border-slate-200 bg-white px-4 py-3 text-base outline-none transition placeholder:text-slate-400 focus:border-blue-400 focus:ring-4 focus:ring-blue-100 sm:text-sm">

                <button type="submit"
                    class="shrink-0 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 sm:px-6">
                    Cari
                </button>
            </form>

            {{-- Produk toko --}}
            <section class="mt-8">

                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-bold text-slate-900 sm:text-lg">
                        {{ $q !== '' ? 'Hasil pencarian “' . $q . '”' : 'Produk di ' . $storeName }}
                    </h2>

                    <span class="shrink-0 text-sm text-slate-400">
                        {{ $products->total() }} produk
                    </span>
                </div>

                @if ($products->isEmpty())

                    <div
                        class="mt-4 grid place-items-center rounded-2xl border border-dashed border-blue-200 bg-white px-6 py-12 text-center sm:py-14">

                        <span class="grid size-14 place-items-center rounded-2xl bg-blue-50 text-2xl">
                            📦
                        </span>

                        <p class="mt-4 font-semibold text-slate-800">
                            {{ $q !== '' ? 'Produk “' . $q . '” tidak ditemukan di toko ini' : 'Toko ini belum punya produk' }}
                        </p>

                        @if ($q !== '')
                            <a href="{{ route('buyer.stores.show', $store->id) }}"
                                class="mt-4 text-sm font-semibold text-blue-700 hover:underline">
                                Lihat semua produk toko
                            </a>
                        @endif
                    </div>
                @else
                    <div class="mt-4 grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-3">

                        @foreach ($products as $p)
                            @php
                                $inStock = $p->stock > 0;
                                $alreadyAsked = in_array($p->id, $requestedProductIds ?? [], true);
                            @endphp

                            <article
                                class="group flex min-w-0 flex-col overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm transition hover:-translate-y-0.5 hover:border-blue-200 hover:shadow-md">

                                {{-- Gambar produk --}}
                                <a href="{{ route('buyer.products.show', $p) }}"
                                    class="grid aspect-[4/3] place-items-center overflow-hidden bg-blue-50/70 text-3xl {{ $inStock ? '' : 'opacity-60' }}">

                                    @if (!empty($p->image))
                                        <img src="{{ asset('storage/' . $p->image) }}" alt="{{ $p->name }}"
                                            loading="lazy" class="size-full object-cover">
                                    @else
                                        📦
                                    @endif
                                </a>

                                <div class="flex flex-1 flex-col p-3 sm:p-4">

                                    {{-- Nama produk --}}
                                    <a href="{{ route('buyer.products.show', $p) }}"
                                        class="line-clamp-2 text-sm font-bold text-slate-900 hover:text-blue-700">
                                        {{ $p->name }}
                                    </a>

                                    {{-- Harga dan stok --}}
                                    <div class="mt-auto flex flex-wrap items-end justify-between gap-x-2 gap-y-0.5 pt-3">

                                        <p class="text-sm font-extrabold text-blue-700 sm:text-base">
                                            Rp {{ number_format($p->price, 0, ',', '.') }}
                                        </p>

                                        <span
                                            class="text-[11px] font-medium {{ $inStock ? 'text-slate-400' : 'text-red-500' }}">
                                            {{ $inStock ? 'Stok ' . $p->stock : 'Stok habis' }}
                                        </span>
                                    </div>

                                    {{-- Tombol Keranjang dan Minta Restock --}}
                                    @if ($inStock)
                                        {{-- Produk tersedia: Tambahkan ke keranjang --}}
                                        <form method="POST" action="{{ route('buyer.cart.store') }}" class="mt-3">

                                            @csrf

                                            <input type="hidden" name="product_id" value="{{ $p->id }}">

                                            <input type="hidden" name="quantity" value="1">

                                            <button type="submit"
                                                class="w-full rounded-lg border border-blue-200 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:border-blue-600 hover:bg-blue-600 hover:text-white">
                                                + Keranjang
                                            </button>
                                        </form>
                                    @else
                                        {{-- Produk habis: Minta Restock --}}
                                        <form method="POST" action="{{ route('buyer.restock.store', $p) }}"
                                            class="mt-3">

                                            @csrf

                                            <button type="submit" @disabled($alreadyAsked)
                                                class="w-full rounded-lg border border-amber-300 bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-700 transition hover:bg-amber-500 hover:text-white disabled:cursor-not-allowed disabled:border-slate-200 disabled:bg-slate-100 disabled:text-slate-400">

                                                {{ $alreadyAsked ? '✓ Menunggu restock' : '🔔 Minta Restock' }}

                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </article>
                        @endforeach

                    </div>

                    {{-- Pagination --}}
                    <div class="mt-6">
                        {{ $products->links() }}
                    </div>

                @endif

            </section>
        </div>
    </div>
@endsection
