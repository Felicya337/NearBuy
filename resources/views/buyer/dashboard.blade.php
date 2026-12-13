@extends('layouts.buyer')

@section('title', 'Beranda Pembeli | NearBuy')

@section('content')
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

        {{-- Judul (kiri) + badge (kanan) --}}
        <div class="flex flex-wrap items-start justify-between gap-3 sm:gap-4">
            <div class="min-w-0">
                <h1 class="text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl lg:text-3xl">
                    Cari toko dan kebutuhan Anda
                </h1>
                <p class="mt-2 text-sm text-slate-500 sm:text-base">
                    Halo, {{ auth()->user()->name }} 👋 Mau belanja apa hari ini?
                </p>
            </div>

            <span
                class="inline-flex items-center rounded-full bg-blue-50 px-3.5 py-1.5 text-xs font-semibold text-blue-700 ring-1 ring-blue-100">
                Pencarian manual, tanpa GPS
            </span>
        </div>

        {{-- Kolom utama: pencarian, toko, produk sejajar satu lebar --}}
        <div class="mt-6 w-full max-w-[70rem]">

            {{-- Pencarian --}}
            <form method="GET" action="{{ route('buyer.dashboard') }}" role="search" class="flex w-full gap-2">
                <label for="q" class="sr-only">Cari toko atau produk</label>
                <input id="q" type="search" name="q" value="{{ $q }}"
                    placeholder="Nama toko / kata kunci produk…" enterkeyhint="search"
                    class="min-w-0 flex-1 rounded-xl border border-slate-200 bg-white px-4 py-3 text-base outline-none transition placeholder:text-slate-400 focus:border-blue-400 focus:ring-4 focus:ring-blue-100 sm:text-sm">
                <button type="submit"
                    class="shrink-0 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 sm:px-6">
                    Cari
                </button>
            </form>

            @if ($q !== '')
                <p class="mt-3 text-sm text-slate-500">
                    Menampilkan hasil untuk <span class="font-semibold text-slate-800">“{{ $q }}”</span> —
                    {{ $stores->count() }} toko, {{ $products->count() }} produk.
                    <a href="{{ route('buyer.dashboard') }}" class="ml-1 font-semibold text-blue-700 hover:underline">Hapus
                        pencarian</a>
                </p>
            @endif

            {{-- Hasil toko --}}
            <section class="mt-8">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-bold text-slate-900 sm:text-lg">
                        {{ $q !== '' ? 'Hasil pencarian toko' : 'Toko di sekitar Anda' }}
                    </h2>
                    <span class="shrink-0 text-sm text-slate-400">{{ $stores->count() }} toko</span>
                </div>

                @if ($stores->isEmpty())
                    <div
                        class="mt-4 grid place-items-center rounded-2xl border border-dashed border-blue-200 bg-white px-6 py-12 text-center sm:py-14">
                        <span class="grid size-14 place-items-center rounded-2xl bg-blue-50 text-2xl">🏪</span>
                        <p class="mt-4 font-semibold text-slate-800">Toko tidak ditemukan</p>
                        <p class="mt-1 text-sm text-slate-500">Coba kata kunci lain atau kosongkan pencarian.</p>
                        @if ($q !== '')
                            <a href="{{ route('buyer.dashboard') }}"
                                class="mt-4 text-sm font-semibold text-blue-700 hover:underline">Lihat semua toko</a>
                        @endif
                    </div>
                @else
                    {{-- Satu toko per baris --}}
                    <div class="mt-4 flex flex-col gap-3 sm:gap-4">
                        @foreach ($stores as $s)
                            @php
                                $name = $s->store_name ?: $s->name;
                                $isOpen = $s->is_open ?? true;
                            @endphp
                            <article
                                class="flex flex-col gap-4 rounded-2xl border border-slate-200/70 bg-white p-4 shadow-sm transition hover:border-blue-200 hover:shadow-md sm:flex-row sm:items-center sm:justify-between sm:p-5">

                                <div class="flex min-w-0 flex-1 items-center gap-3 sm:gap-4">
                                    <span
                                        class="grid size-14 shrink-0 place-items-center rounded-2xl bg-blue-50 text-xl font-extrabold text-blue-700 sm:size-16">
                                        {{ mb_strtoupper(mb_substr($name, 0, 1)) }}
                                    </span>

                                    <div class="min-w-0">
                                        <a href="{{ route('buyer.stores.show', $s->id) }}"
                                            class="block truncate text-base font-bold text-slate-900 hover:text-blue-700">{{ $name }}</a>
                                        <p class="mt-0.5 text-sm text-slate-500">
                                            {{ $s->products_count }} produk
                                            @if (!empty($s->rating))
                                                · ★ {{ number_format($s->rating, 1, ',', '.') }}
                                            @endif
                                        </p>
                                        <span
                                            class="mt-1.5 inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold
                                            {{ $isOpen ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100' : 'bg-slate-100 text-slate-500 ring-1 ring-slate-200' }}">
                                            <span
                                                class="size-1.5 rounded-full {{ $isOpen ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                            Status Toko: {{ $isOpen ? 'Buka' : 'Tutup' }}
                                        </span>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-2 sm:flex sm:shrink-0">
                                    <a href="{{ route('buyer.chat.start', $s->id) }}"
                                        class="inline-flex items-center justify-center rounded-xl border border-blue-200 bg-white px-5 py-2.5 text-sm font-semibold text-blue-700 transition hover:border-blue-600 hover:bg-blue-600 hover:text-white">
                                        Chat
                                    </a>
                                    <a href="{{ route('buyer.stores.show', $s->id) }}"
                                        class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">
                                        Lihat Toko
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- Produk --}}
            <section id="produk" class="mt-10 scroll-mt-24">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-base font-bold text-slate-900 sm:text-lg">
                        @if ($activeStore)
                            Produk di {{ $activeStore->store_name ?: $activeStore->name }}
                        @elseif ($q !== '')
                            Hasil pencarian produk “{{ $q }}”
                        @else
                            Produk populer
                        @endif
                    </h2>

                    @if ($activeStore)
                        <a href="{{ route('buyer.dashboard', array_filter(['q' => $q])) }}"
                            class="text-sm font-semibold text-blue-700 hover:underline">Tampilkan semua produk</a>
                    @else
                        <span class="text-sm text-slate-400">{{ $products->count() }} produk</span>
                    @endif
                </div>

                @if ($products->isEmpty())
                    <div
                        class="mt-4 grid place-items-center rounded-2xl border border-dashed border-blue-200 bg-white px-6 py-12 text-center sm:py-14">
                        <span class="grid size-14 place-items-center rounded-2xl bg-blue-50 text-2xl">📦</span>
                        <p class="mt-4 font-semibold text-slate-800">
                            {{ $q !== '' ? 'Produk “' . $q . '” tidak ditemukan' : 'Belum ada produk tersedia' }}
                        </p>
                        <p class="mt-1 text-sm text-slate-500">
                            {{ $q !== '' ? 'Coba nama produk atau toko lain, misalnya “beras”.' : 'Produk yang stoknya ada akan tampil di sini.' }}
                        </p>
                    </div>
                @else
                    {{-- HP: 2 kolom · tablet/laptop: 3 kolom --}}
                    <div class="mt-4 grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-3">
                        @foreach ($products as $p)
                            <article
                                class="group flex min-w-0 flex-col overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm transition hover:-translate-y-0.5 hover:border-blue-200 hover:shadow-md">
                                <a href="{{ route('buyer.products.show', $p) }}"
                                    class="grid aspect-[4/3] place-items-center overflow-hidden bg-blue-50/70 text-3xl">
                                    @if (!empty($p->image))
                                        <img src="{{ asset('storage/' . $p->image) }}" alt="{{ $p->name }}"
                                            loading="lazy" class="size-full object-cover">
                                    @else
                                        📦
                                    @endif
                                </a>

                                <div class="flex flex-1 flex-col p-3 sm:p-4">
                                    <a href="{{ route('buyer.products.show', $p) }}"
                                        class="line-clamp-2 text-sm font-bold text-slate-900 hover:text-blue-700">{{ $p->name }}</a>
                                    <a href="{{ route('buyer.stores.show', $p->user_id) }}"
                                        class="mt-1 block truncate text-xs text-slate-500 hover:text-blue-700">
                                        {{ $p->user->store_name ?: $p->user->name }}
                                    </a>

                                    <div class="mt-auto flex flex-wrap items-end justify-between gap-x-2 gap-y-0.5 pt-3">
                                        <p class="text-sm font-extrabold text-blue-700 sm:text-base">
                                            Rp {{ number_format($p->price, 0, ',', '.') }}
                                        </p>
                                        <span class="text-[11px] font-medium text-slate-400">Stok
                                            {{ $p->stock }}</span>
                                    </div>

                                    <form method="POST" action="{{ route('buyer.cart.store') }}" class="mt-3">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $p->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit"
                                            class="w-full rounded-lg border border-blue-200 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:border-blue-600 hover:bg-blue-600 hover:text-white">
                                            + Keranjang
                                        </button>
                                    </form>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection
