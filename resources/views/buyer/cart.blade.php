@extends('layouts.buyer')

@section('title', 'Keranjang | NearBuy')

@section('content')
    <div class="mx-auto w-full max-w-[92rem] px-4 py-8 sm:px-6 lg:px-10">

        {{-- Tombol kembali ke dashboard --}}
        <a href="{{ route('buyer.dashboard') }}"
            class="mb-5 inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-blue-700">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                class="size-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali
        </a>

        @if (session('status'))
            <div class="mb-6 rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-900">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                @foreach ($errors->all() as $e)
                    <p>{{ $e }}</p>
                @endforeach
            </div>
        @endif

        <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Keranjang Belanja</h1>
        <p class="mt-2 text-slate-500">
            Pilih produk yang ingin dipesan. Produk dari toko berbeda dibuat sebagai pesanan terpisah.
        </p>

        @if ($groups->isEmpty())
            <div
                class="mt-6 grid gap-6 lg:grid-cols-[minmax(0,1fr)_22rem] lg:items-start xl:grid-cols-[minmax(0,1fr)_24rem]">

                <div
                    class="grid place-items-center rounded-2xl border border-dashed border-blue-200 bg-white px-6 py-16 text-center">
                    <span class="grid size-14 place-items-center rounded-2xl bg-blue-50 text-2xl">🛒</span>
                    <p class="mt-4 font-semibold text-slate-800">Keranjang kosong.</p>
                    <p class="mt-1 text-sm text-slate-500">
                        Cari produk yang Anda butuhkan lalu tambahkan ke sini.
                    </p>
                    <a href="{{ route('buyer.dashboard') }}"
                        class="mt-5 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">
                        Mulai belanja
                    </a>
                </div>

                <aside class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm">
                    <h2 class="text-lg font-bold text-slate-900">Ringkasan Pesanan</h2>

                    <div class="mt-4 flex items-baseline justify-between border-t border-slate-100 pt-3">
                        <span class="font-semibold text-slate-700">Subtotal</span>
                        <span class="text-xl font-extrabold text-blue-700">Rp 0</span>
                    </div>

                    <p class="mt-5 text-sm font-semibold text-slate-700">Metode pesanan</p>

                    <div
                        class="mt-2 rounded-xl border border-blue-200 bg-blue-50/60 px-4 py-3 text-sm font-semibold text-blue-900">
                        Ambil di Toko (Pick-up)
                    </div>

                    <button type="button" disabled
                        class="mt-5 w-full cursor-not-allowed rounded-xl bg-slate-200 px-5 py-3.5 text-sm font-semibold text-slate-400">
                        Keranjang kosong
                    </button>

                    <p class="mt-3 text-xs text-slate-500">Tidak tersedia opsi pengantaran.</p>
                </aside>
            </div>
        @else
            <form id="checkout" method="POST" action="{{ route('buyer.orders.store') }}"
                class="mt-6 grid gap-6 lg:grid-cols-[minmax(0,1fr)_22rem] lg:items-start xl:grid-cols-[minmax(0,1fr)_24rem]">

                @csrf

                <div class="space-y-4">

                    <label
                        class="flex items-center gap-3 rounded-2xl border border-slate-200/70 bg-white px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm sm:px-5">

                        <input type="checkbox" data-all-check class="size-4 rounded accent-blue-600">
                        Pilih semua
                    </label>

                    @foreach ($groups as $partnerId => $rows)
                        @php
                            $store = $rows->first()->product->user;
                            $storeName = $store->store_name ?: $store->name;
                        @endphp

                        <section data-group
                            class="overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm">

                            <header class="flex items-center gap-3 border-b border-slate-100 px-4 py-3 sm:px-5">

                                <input type="checkbox" data-group-check aria-label="Pilih semua dari {{ $storeName }}"
                                    class="size-4 rounded accent-blue-600">

                                <span
                                    class="grid size-8 shrink-0 place-items-center rounded-lg bg-blue-50 text-xs font-bold text-blue-700">
                                    {{ mb_strtoupper(mb_substr($storeName, 0, 1)) }}
                                </span>

                                <p class="min-w-0 flex-1 truncate text-sm font-bold text-slate-900">
                                    {{ $storeName }}
                                </p>

                                <a href="{{ route('buyer.chat.start', $store->id) }}"
                                    class="shrink-0 text-xs font-semibold text-blue-700 hover:underline">
                                    Chat
                                </a>
                            </header>

                            <ul class="divide-y divide-slate-100">

                                @foreach ($rows as $it)
                                    @php
                                        $p = $it->product;
                                        $out = !$p->is_available || $p->stock < 1;
                                    @endphp

                                    <li data-row data-id="{{ $it->id }}" data-price="{{ (int) round($p->price) }}"
                                        data-stock="{{ $p->stock }}" data-qty="{{ $it->quantity }}"
                                        class="flex gap-3 p-4 sm:gap-4 sm:px-5 {{ $out ? 'opacity-60' : '' }}">

                                        <input type="checkbox" name="items[]" value="{{ $it->id }}" data-item-check
                                            @checked(($preselect ? $preselect === $it->id : true) && !$out) @disabled($out)
                                            aria-label="Pilih {{ $p->name }}"
                                            class="mt-1 size-4 shrink-0 rounded accent-blue-600">

                                        <a href="{{ route('buyer.products.show', $p) }}"
                                            class="grid size-16 shrink-0 place-items-center overflow-hidden rounded-xl bg-blue-50/70 text-2xl sm:size-20">

                                            @if (!empty($p->image))
                                                <img src="{{ asset('storage/' . $p->image) }}" alt=""
                                                    class="size-full object-cover">
                                            @else
                                                📦
                                            @endif

                                        </a>

                                        <div class="min-w-0 flex-1">

                                            <a href="{{ route('buyer.products.show', $p) }}"
                                                class="line-clamp-2 text-sm font-semibold text-slate-900 hover:text-blue-700">
                                                {{ $p->name }}
                                            </a>

                                            <p class="mt-0.5 text-xs text-slate-500">
                                                Rp {{ number_format($p->price, 0, ',', '.') }} · Stok {{ $p->stock }}
                                            </p>

                                            @if ($out)
                                                <p class="mt-1 text-xs font-semibold text-red-600">
                                                    Produk sedang tidak tersedia
                                                </p>
                                            @endif

                                            <div class="mt-3 flex flex-wrap items-center justify-between gap-3">

                                                <div
                                                    class="inline-flex items-center rounded-lg border border-slate-200 bg-white">

                                                    <button type="button" data-dec aria-label="Kurangi"
                                                        class="grid size-9 place-items-center text-lg text-slate-600 transition hover:text-blue-700 disabled:text-slate-300">
                                                        −
                                                    </button>

                                                    <span data-qty-text
                                                        class="w-9 text-center text-sm font-semibold text-slate-900">
                                                        {{ $it->quantity }}
                                                    </span>

                                                    <button type="button" data-inc aria-label="Tambah"
                                                        class="grid size-9 place-items-center text-lg text-slate-600 transition hover:text-blue-700 disabled:text-slate-300">
                                                        +
                                                    </button>

                                                </div>

                                                <div class="flex items-center gap-3">

                                                    <p data-line-total class="text-sm font-extrabold text-blue-700">
                                                    </p>

                                                    <button type="button" data-remove aria-label="Hapus"
                                                        class="grid size-9 place-items-center rounded-lg text-slate-400 transition hover:bg-red-50 hover:text-red-600">

                                                        <svg viewBox="0 0 24 24" class="size-4" fill="none"
                                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round" aria-hidden="true">
                                                            <path d="M3 6h18" />
                                                            <path d="M8 6V4h8v2" />
                                                            <path d="m19 6-1 14H6L5 6" />
                                                        </svg>

                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach

                            </ul>

                            <div class="border-t border-slate-100 bg-slate-50/60 p-4 sm:px-5">

                                <label class="text-xs font-semibold text-slate-600" for="note-{{ $partnerId }}">
                                    Pesan untuk penjual (opsional)
                                </label>

                                <textarea id="note-{{ $partnerId }}" name="note[{{ $partnerId }}]" rows="2" maxlength="300"
                                    placeholder="Tulis pesan / pertanyaan…"
                                    class="mt-1.5 w-full resize-none rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-base outline-none transition placeholder:text-slate-400 focus:border-blue-400 focus:ring-4 focus:ring-blue-100 sm:text-sm">{{ old("note.$partnerId") }}</textarea>

                            </div>

                        </section>
                    @endforeach

                </div>

                <aside class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm lg:sticky lg:top-6">

                    <h2 class="text-lg font-bold text-slate-900">Ringkasan Pesanan</h2>

                    <dl class="mt-4 space-y-2 text-sm">

                        <div class="flex justify-between text-slate-500">
                            <dt>Produk dipilih</dt>
                            <dd id="sum-count" class="font-semibold text-slate-800">0</dd>
                        </div>

                        <div class="flex items-baseline justify-between border-t border-slate-100 pt-3">
                            <dt class="font-semibold text-slate-700">Subtotal</dt>
                            <dd id="sum-total" class="text-xl font-extrabold text-blue-700">Rp 0</dd>
                        </div>

                    </dl>

                    <p class="mt-5 text-sm font-semibold text-slate-700">Metode pesanan</p>

                    <div
                        class="mt-2 flex items-center gap-3 rounded-xl border border-blue-200 bg-blue-50/60 px-4 py-3 text-sm font-semibold text-blue-900">

                        <span class="grid size-4 place-items-center rounded-full border-2 border-blue-600">
                            <span class="size-2 rounded-full bg-blue-600"></span>
                        </span>

                        Ambil di Toko (Pick-up)
                    </div>

                    <button id="btn-order" type="submit" disabled
                        class="mt-5 w-full rounded-xl bg-blue-600 px-5 py-3.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-slate-200 disabled:text-slate-400 disabled:shadow-none">
                        Buat Pesanan
                    </button>

                    <p class="mt-3 text-xs leading-relaxed text-slate-500">
                        Tidak tersedia opsi pengantaran. Pembayaran dilakukan langsung di toko saat mengambil pesanan.
                        Pesanan bisa dibatalkan selama toko belum mengemasnya.
                    </p>

                </aside>

            </form>

            <script>
                (function() {

                    const form = document.getElementById('checkout');
                    if (!form) return;

                    const CSRF = @json(csrf_token());
                    const ITEM_URL = @json(route('buyer.cart.update', ['item' => '__ID__']));

                    const countEl = document.getElementById('sum-count');
                    const totalEl = document.getElementById('sum-total');
                    const btn = document.getElementById('btn-order');
                    const allCheck = form.querySelector('[data-all-check]');

                    // Badge jumlah keranjang di navbar
                    const navBadge = document.getElementById('nav-cart-count');

                    const rp = (n) => 'Rp ' + Math.round(n).toLocaleString('id-ID');

                    const rows = () => Array.from(form.querySelectorAll('[data-row]'));

                    const enabledChecks = (scope) =>
                        Array.from(scope.querySelectorAll('[data-item-check]:not(:disabled)'));

                    function api(method, id, body) {
                        return fetch(ITEM_URL.replace('__ID__', id), {
                            method: method,
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': CSRF
                            },
                            body: body ? JSON.stringify(body) : undefined
                        });
                    }

                    function paintRow(r) {
                        const q = +r.dataset.qty;
                        const price = +r.dataset.price;
                        const stock = +r.dataset.stock;

                        r.querySelector('[data-qty-text]').textContent = q;
                        r.querySelector('[data-line-total]').textContent = rp(q * price);

                        r.querySelector('[data-dec]').disabled = q <= 1;
                        r.querySelector('[data-inc]').disabled = q >= stock;
                    }

                    // Hitung ulang ringkasan dan sinkronkan badge navbar
                    function recalc() {

                        let n = 0,
                            t = 0;

                        rows().forEach((r) => {
                            const c = r.querySelector('[data-item-check]');

                            if (c.checked && !c.disabled) {
                                n++;
                                t += r.dataset.qty * r.dataset.price;
                            }
                        });

                        countEl.textContent = n;
                        totalEl.textContent = rp(t);
                        btn.disabled = n === 0;

                        form.querySelectorAll('[data-group]').forEach((g) => {
                            const cs = enabledChecks(g);

                            g.querySelector('[data-group-check]').checked =
                                cs.length > 0 && cs.every((c) => c.checked);
                        });

                        const all = enabledChecks(form);

                        allCheck.checked =
                            all.length > 0 && all.every((c) => c.checked);

                        // Sinkronkan badge keranjang di navbar dengan jumlah produk di keranjang
                        if (navBadge) {
                            navBadge.textContent = rows().length;
                        }
                    }

                    // Event perubahan checkbox
                    form.addEventListener('change', (e) => {

                        if (e.target.matches('[data-group-check]')) {
                            enabledChecks(e.target.closest('[data-group]'))
                                .forEach((c) => c.checked = e.target.checked);
                        }

                        if (e.target.matches('[data-all-check]')) {
                            enabledChecks(form)
                                .forEach((c) => c.checked = e.target.checked);
                        }

                        recalc();
                    });

                    // Event tombol tambah, kurang, dan hapus
                    form.addEventListener('click', async (e) => {

                        const row = e.target.closest('[data-row]');
                        if (!row) return;

                        const inc = e.target.closest('[data-inc]');
                        const dec = e.target.closest('[data-dec]');
                        const rm = e.target.closest('[data-remove]');

                        // Tambah atau kurangi jumlah produk
                        if (inc || dec) {

                            const next = +row.dataset.qty + (inc ? 1 : -1);

                            if (next < 1 || next > +row.dataset.stock) return;

                            const prev = row.dataset.qty;

                            row.dataset.qty = next;

                            paintRow(row);
                            recalc();

                            try {
                                const res = await api('PATCH', row.dataset.id, {
                                    quantity: next
                                });

                                if (!res.ok) throw new Error();

                                const d = await res.json();

                                row.dataset.qty = d.quantity;
                                row.dataset.stock = d.stock;

                            } catch (_) {
                                row.dataset.qty = prev;
                            }

                            paintRow(row);
                            recalc();
                        }

                        // Hapus produk dari keranjang
                        if (rm) {

                            if (!confirm('Hapus produk ini dari keranjang?')) return;

                            const res = await api('DELETE', row.dataset.id);

                            if (!res.ok) return;

                            const group = row.closest('[data-group]');

                            row.remove();

                            if (!group.querySelector('[data-row]')) {
                                group.remove();
                            }

                            // Jika keranjang kosong, muat ulang halaman
                            if (!rows().length) {
                                location.reload();
                            } else {
                                // Update ringkasan dan badge navbar tanpa reload
                                recalc();
                            }
                        }

                    });

                    // Inisialisasi tampilan awal
                    rows().forEach(paintRow);
                    recalc();

                })();
            </script>

        @endif

    </div>
@endsection
