@extends('layouts.partner')

@section('title', 'Notifikasi Restock | NearBuy')

@php
    $formatTime = function ($date) {
        $time = $date->format('H.i');

        if ($date->isToday()) {
            return 'Hari ini, ' . $time;
        }

        if ($date->isYesterday()) {
            return 'Kemarin, ' . $time;
        }

        return $date->translatedFormat('d M Y') . ', ' . $time;
    };
@endphp

@section('content')

    {{-- Pesan Sukses --}}
    @if (session('status'))
        <div class="mb-6 rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-900">
            {{ session('status') }}
        </div>
    @endif

    {{-- Pesan Error --}}
    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Header --}}
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">
                Notifikasi Restock
            </h1>

            <p class="mt-2 text-slate-500">
                Pembeli yang meminta kabar saat produk tersedia kembali.
            </p>
        </div>

        {{-- Tombol Kirim Semua --}}
        <form method="POST" action="{{ route('partner.restock.send_all') }}"
            onsubmit="return confirm('Kirim notifikasi ke semua pembeli yang menunggu?')">

            @csrf

            <button type="submit" @disabled($pendingCount === 0)
                class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-slate-200 disabled:text-slate-400 disabled:shadow-none">

                <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m22 2-7 20-4-9-9-4 20-7Z" />
                </svg>

                Kirim Semua

                @if ($pendingCount > 0)
                    <span class="rounded-full bg-white/20 px-2 py-0.5 text-xs">
                        {{ $pendingCount }}
                    </span>
                @endif
            </button>
        </form>
    </div>

    {{-- Daftar Permintaan Restock --}}
    @if ($requests->isEmpty())

        {{-- Tampilan Kosong --}}
        <div
            class="mt-8 grid place-items-center rounded-2xl border border-dashed border-blue-200 bg-white px-6 py-20 text-center">

            <span class="grid size-14 place-items-center rounded-2xl bg-blue-50 text-2xl">
                🔔
            </span>

            <p class="mt-4 font-semibold text-slate-800">
                Belum ada permintaan restock
            </p>

            <p class="mt-1 text-sm text-slate-500">
                Saat pembeli meminta kabar untuk produk yang habis,
                permintaannya muncul di sini.
            </p>
        </div>
    @else
        {{-- Tabel Permintaan Restock --}}
        <div class="mt-8 overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm">

            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm">

                    <thead>
                        <tr class="bg-blue-50/70 text-xs font-semibold uppercase tracking-wider text-blue-900/70">

                            <th class="px-6 py-4">
                                Produk
                            </th>

                            <th class="px-4 py-4">
                                Nama Konsumen
                            </th>

                            <th class="px-4 py-4">
                                Waktu Request
                            </th>

                            <th class="px-6 py-4">
                                Status
                            </th>

                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @foreach ($requests as $r)
                            <tr class="transition hover:bg-blue-50/30">

                                {{-- Nama Produk --}}
                                <td class="px-6 py-4 font-semibold text-slate-900">
                                    {{ $r->product->name }}
                                </td>

                                {{-- Nama Pembeli --}}
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-3">

                                        <span
                                            class="grid size-8 shrink-0 place-items-center rounded-full bg-blue-50 text-xs font-bold text-blue-700">
                                            {{ strtoupper(mb_substr($r->buyer->name, 0, 1)) }}
                                        </span>

                                        <span class="text-slate-700">
                                            {{ $r->buyer->name }}
                                        </span>

                                    </div>
                                </td>

                                {{-- Waktu Request --}}
                                <td class="whitespace-nowrap px-4 py-4 text-slate-500">
                                    {{ $formatTime($r->created_at) }}
                                </td>

                                {{-- Status Notifikasi --}}
                                <td class="px-6 py-4">

                                    @if ($r->notified_at)
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-3.5 py-1.5 text-xs font-semibold text-blue-700 ring-1 ring-blue-100">

                                            <svg viewBox="0 0 24 24" class="size-3.5" fill="none" stroke="currentColor"
                                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                                aria-hidden="true">

                                                <path d="m5 12 5 5 9-10" />

                                            </svg>

                                            Terkirim
                                        </span>
                                    @else
                                        {{-- Tombol Kirim Notifikasi --}}
                                        <form method="POST" action="{{ route('partner.restock.send', $r->id) }}">

                                            @csrf

                                            <button type="submit"
                                                class="rounded-lg border border-blue-200 bg-white px-4 py-2 text-sm font-medium text-blue-700 transition hover:border-blue-600 hover:bg-blue-600 hover:text-white">

                                                Kirim Notifikasi Restock

                                            </button>

                                        </form>
                                    @endif

                                </td>

                            </tr>
                        @endforeach

                    </tbody>

                </table>
            </div>
        </div>

    @endif

@endsection
