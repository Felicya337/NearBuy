@extends('layouts.partner')

@section('title', ($product ? 'Edit Produk' : 'Tambah Produk') . ' | NearBuy')

@php
    $input =
        'mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-800 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/15';
@endphp

@section('content')
    <a href="{{ route('partner.products') }}"
        class="inline-flex items-center gap-1 text-sm font-semibold text-blue-600 transition hover:text-blue-800">
        ← Kembali ke daftar produk
    </a>

    <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900">
        {{ $product ? 'Edit Produk' : 'Tambah Produk Baru' }}
    </h1>
    <p class="mt-2 text-slate-500">Isi detail produk dengan lengkap dan benar.</p>

    <form method="POST"
        action="{{ $product ? route('partner.products.update', $product->id) : route('partner.products.store') }}"
        class="mt-8 max-w-2xl space-y-6 rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm sm:p-8">
        @csrf
        @if ($product)
            @method('PUT')
        @endif

        <div>
            <label for="name" class="text-sm font-semibold text-slate-700">Nama Produk</label>
            <input id="name" name="name" type="text" value="{{ old('name', $product?->name) }}"
                placeholder="Contoh: Beras 5 kg" class="{{ $input }}" required>
            @error('name')
                <p class="mt-1.5 text-sm text-blue-700">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid gap-6 sm:grid-cols-2">
            <div>
                <label for="price" class="text-sm font-semibold text-slate-700">Harga</label>
                <div class="relative">
                    <span
                        class="pointer-events-none absolute left-4 top-1/2 mt-1 -translate-y-1/2 text-sm text-slate-400">Rp</span>
                    <input id="price" name="price" type="number" min="0"
                        value="{{ old('price', $product?->price) }}" placeholder="72000" class="{{ $input }} pl-11"
                        required>
                </div>
                @error('price')
                    <p class="mt-1.5 text-sm text-blue-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="stock" class="text-sm font-semibold text-slate-700">Jumlah Stok</label>
                <input id="stock" name="stock" type="number" min="0"
                    value="{{ old('stock', $product?->stock ?? 0) }}" class="{{ $input }}" required>
                @error('stock')
                    <p class="mt-1.5 text-sm text-blue-700">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <label class="flex cursor-pointer items-center gap-3 rounded-xl bg-blue-50/60 px-4 py-3">
            <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $product?->is_available ?? true))
                class="size-5 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
            <span class="text-sm text-slate-700">
                <span class="font-semibold">Produk tersedia</span>
                <span class="block text-xs text-slate-500">Jika stok 0, status otomatis menjadi Habis.</span>
            </span>
        </label>

        <div class="flex flex-wrap gap-3 pt-2">
            <button type="submit"
                class="rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">
                {{ $product ? 'Simpan Perubahan' : 'Tambah Produk' }}
            </button>
            <a href="{{ route('partner.products') }}"
                class="rounded-xl border border-slate-200 px-6 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                Batal
            </a>
        </div>
    </form>
@endsection
