@extends('layouts.buyer')

@section('title', 'Chat dengan Toko | NearBuy')

@section('content')
    <div class="mx-auto w-full max-w-[92rem] px-4 py-8 sm:px-6 lg:px-10">

        <a href="{{ route('buyer.dashboard') }}"
            class="mb-5 inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-blue-700">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                class="size-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali
        </a>

        <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">
            Chat dengan Toko
        </h1>

        <p class="mt-2 text-slate-500">
            Tanyakan stok dan produk langsung ke penjual.
        </p>

        <div class="mt-6">
            @include('chat._panel', ['heightClass' => 'h-[calc(100dvh-17rem)] min-h-[28rem]'])
        </div>
    </div>
@endsection
