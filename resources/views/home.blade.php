@extends('layouts/app')

@section('title', 'NearBuy by Del Food | Belanja Kebutuhan Harian, Semua Pasti Ada')

@php
    $icons = [
        'stock' => '<path d="M21 8 12 3 3 8m18 0-9 5m9-5v8l-9 5m0-8L3 8m9 5v8M3 8v8l9 5" />',
        'chat' => '<path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12Z" />',
        'restock' => '<path d="M20 11a8 8 0 0 0-14.9-3M4 4v4h4M4 13a8 8 0 0 0 14.9 3M20 20v-4h-4" />',
        'bag' => '<path d="M6 7h12l1 13H5L6 7Zm3 0a3 3 0 0 1 6 0" />',
    ];
    $registerUrl = Route::has('register') ? route('register') : '#';
@endphp

@section('content')
    <div class="mx-auto w-full max-w-[92rem] px-4 sm:px-6 lg:px-10">

        {{-- HERO --}}
        <section class="hero-bg mt-6 rounded-md px-5 py-10 sm:mt-8 sm:px-10 sm:py-16">
            <h1 class="max-w-3xl text-3xl font-extrabold leading-tight tracking-tight text-white sm:text-4xl lg:text-5xl">
                Belanja Kebutuhan Harian, Semua Pasti Ada.
            </h1>
            <p class="mt-4 max-w-xl text-base text-brand-100 sm:text-lg">
                Menghubungkan toko kelontong terdekat dengan kebutuhan Anda.
            </p>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                <a href="{{ route('register', ['role' => 'buyer']) }}" data-open-register="buyer"
                    class="btn btn-solid text-center">Daftar Sekarang · Pembeli</a>
                <a href="{{ route('register', ['role' => 'partner']) }}" data-open-register="partner"
                    class="btn btn-outline text-center">Daftar Mitra · Pemilik Toko</a>
            </div>
        </section>

        {{-- KENAPA NEARBUY --}}
        <section class="mt-12">
            <h2 class="text-xl font-bold text-brand-900 sm:text-2xl">Kenapa NearBuy?</h2>

            <div class="mt-5 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($features as $f)
                    <article
                        class="flex gap-4 rounded-md border border-brand-100 bg-white p-5 transition duration-200 hover:-translate-y-1 hover:border-brand-300 hover:shadow-lg">
                        <div class="grid size-14 shrink-0 place-items-center rounded-md bg-brand-600 text-white">
                            <svg viewBox="0 0 24 24" class="size-7" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">{!! $icons[$f['icon']] !!}</svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-brand-900">{{ $f['title'] }}</h3>
                            <p class="mt-1 text-sm leading-relaxed text-brand-800/80">{{ $f['text'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- Jarak sebelum footer --}}
        <div class="h-16"></div>
    </div>
@endsection
