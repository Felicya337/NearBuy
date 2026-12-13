@extends('layouts.partner')

@section('title', 'Kelola Produk | NearBuy')

@section('content')
    {{-- Header --}}
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Kelola Produk dan Stok</h1>
            <p class="mt-2 text-slate-500">Update status ketersediaan dan angka stok dengan cepat.</p>
        </div>

        <button type="button" data-open-create
            class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 hover:shadow-blue-700/25">
            <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2.2"
                stroke-linecap="round" aria-hidden="true">
                <path d="M12 5v14M5 12h14" />
            </svg>
            Tambah Produk Baru
        </button>
    </div>

    @if ($errors->any())
        <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            @foreach ($errors->all() as $e)
                <p>{{ $e }}</p>
            @endforeach
        </div>
    @endif

    @if ($products->isEmpty())
        <div
            class="mt-8 grid place-items-center rounded-2xl border border-dashed border-blue-200 bg-white px-6 py-20 text-center">
            <span class="grid size-14 place-items-center rounded-2xl bg-blue-50 text-2xl">📦</span>
            <p class="mt-4 font-semibold text-slate-800">Belum ada produk</p>
            <p class="mt-1 text-sm text-slate-500">Tambahkan produk pertama toko Anda untuk mulai berjualan.</p>
            <button type="button" data-open-create
                class="mt-6 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                + Tambah Produk Baru
            </button>
        </div>
    @else
        {{-- Form simpan massal --}}
        <form id="bulk-form" method="POST" action="{{ route('partner.products.bulk') }}">
            @csrf
            @method('PUT')
        </form>

        <div class="mt-8 overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead>
                        <tr class="bg-blue-50/70 text-xs font-semibold uppercase tracking-wider text-blue-900/70">
                            <th class="px-6 py-4">Produk</th>
                            <th class="px-4 py-4">Harga</th>
                            <th class="px-4 py-4">Jumlah Stok</th>
                            <th class="px-4 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @foreach ($products as $p)
                            @php
                                $payload = [
                                    'id' => $p->id,
                                    'name' => $p->name,
                                    'description' => $p->description,
                                    'price' => $p->price,
                                    'stock' => $p->stock,
                                    'available' => (bool) ($p->is_available && $p->stock > 0),
                                    'image' => $p->image ? asset('storage/' . $p->image) : null,
                                ];
                            @endphp
                            <tr class="transition hover:bg-blue-50/30" data-product="{{ json_encode($payload) }}">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <span
                                            class="grid size-12 shrink-0 place-items-center overflow-hidden rounded-xl bg-blue-50 text-xl">
                                            @if ($p->image)
                                                <img src="{{ asset('storage/' . $p->image) }}" alt=""
                                                    class="size-full object-cover">
                                            @else
                                                📦
                                            @endif
                                        </span>
                                        <span class="font-semibold text-slate-900">{{ $p->name }}</span>
                                    </div>
                                </td>

                                <td class="whitespace-nowrap px-4 py-4 text-slate-600">
                                    Rp {{ number_format($p->price, 0, ',', '.') }}
                                </td>

                                <td class="px-4 py-4">
                                    <input type="number" min="0" form="bulk-form"
                                        name="items[{{ $p->id }}][stock]"
                                        value="{{ old("items.$p->id.stock", $p->stock) }}" data-stock
                                        data-prev="{{ $p->stock }}"
                                        class="w-24 rounded-lg border border-slate-200 bg-white px-3 py-2 text-slate-800 shadow-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/15">
                                </td>

                                <td class="px-4 py-4">
                                    <label class="inline-flex cursor-pointer select-none">
                                        <input type="checkbox" class="peer sr-only" form="bulk-form" data-status
                                            name="items[{{ $p->id }}][is_available]" value="1"
                                            @checked($p->is_available && $p->stock > 0)>
                                        <span
                                            class="hidden rounded-full bg-blue-600 px-4 py-1.5 text-xs font-semibold text-white shadow-sm ring-1 ring-blue-600 transition peer-checked:inline-block peer-focus-visible:ring-4 peer-focus-visible:ring-blue-500/30">
                                            Tersedia
                                        </span>
                                        <span
                                            class="inline-block rounded-full bg-slate-100 px-4 py-1.5 text-xs font-semibold text-slate-500 ring-1 ring-slate-200 transition peer-checked:hidden">
                                            Habis
                                        </span>
                                    </label>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex justify-end gap-2">
                                        <button type="button" data-view
                                            class="rounded-lg border border-slate-200 px-3.5 py-1.5 text-sm font-medium text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700">
                                            Lihat
                                        </button>
                                        <button type="button" data-edit
                                            class="rounded-lg border border-slate-200 px-3.5 py-1.5 text-sm font-medium text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700">
                                            Edit
                                        </button>
                                        <button type="submit" form="delete-{{ $p->id }}"
                                            onclick="return confirm('Hapus produk {{ addslashes($p->name) }}?')"
                                            class="rounded-lg border border-red-200 px-3.5 py-1.5 text-sm font-medium text-red-600 transition hover:bg-red-50">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-100 bg-slate-50/60 px-6 py-4 text-sm text-slate-500">
                Stok adalah angka pasti; status tersedia/habis dapat diubah langsung.
            </div>
        </div>

        {{-- Form hapus (di luar tabel agar tidak nested) --}}
        @foreach ($products as $p)
            <form id="delete-{{ $p->id }}" method="POST" action="{{ route('partner.products.destroy', $p->id) }}"
                class="hidden">
                @csrf
                @method('DELETE')
            </form>
        @endforeach

        <button type="submit" form="bulk-form"
            class="mt-6 rounded-xl bg-blue-950 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-950/20 transition hover:bg-blue-900">
            Simpan Perubahan
        </button>
    @endif

    {{-- Pop-up tambah / edit / lihat produk --}}
    @include('partner.partials.product-modal')

    <script>
        // Sinkronkan stok dan status pada tabel
        document.querySelectorAll('tbody tr').forEach(function(row) {
            const stock = row.querySelector('[data-stock]');
            const status = row.querySelector('[data-status]');
            if (!stock || !status) return;

            stock.addEventListener('input', function() {
                const value = parseInt(stock.value, 10) || 0;
                const prev = parseInt(stock.dataset.prev, 10) || 0;

                if (value === 0) status.checked = false;
                else if (prev === 0) status.checked = true;

                stock.dataset.prev = value;
            });

            status.addEventListener('change', function() {
                if (status.checked && (parseInt(stock.value, 10) || 0) === 0) {
                    status.checked = false;
                }
            });
        });
    </script>
@endsection
