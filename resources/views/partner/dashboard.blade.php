@extends('layouts.partner')

@section('title', 'Dashboard Mitra | NearBuy')

@php
    $cards = [
        [
            'label' => 'Total Produk',
            'value' => $totalProducts,
            'hint' => 'Semua produk di toko Anda',
            'route' => 'partner.products',
            'iconBg' => 'bg-blue-50 text-blue-600',
            'icon' =>
                '<path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/>',
        ],
        [
            'label' => 'Produk Habis',
            'value' => $outOfStock,
            'hint' => 'Stok 0 atau tidak tersedia',
            'route' => 'partner.products',
            'iconBg' => 'bg-amber-50 text-amber-600',
            'icon' =>
                '<path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/>',
        ],
        [
            'label' => 'Permintaan Restock',
            'value' => $pendingRestock,
            'hint' => 'Menunggu notifikasi Anda',
            'route' => 'partner.restock',
            'iconBg' => 'bg-violet-50 text-violet-600',
            'icon' => '<path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>',
        ],
        [
            'label' => 'Pesanan Hari Ini',
            'value' => $ordersToday,
            'hint' => 'Pesanan masuk hari ini',
            'route' => 'partner.orders',
            'iconBg' => 'bg-sky-50 text-sky-600',
            'icon' =>
                '<path d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2Z"/>',
        ],
        [
            'label' => 'Pesan Belum Dibaca',
            'value' => $unreadMessages,
            'hint' => 'Chat dari pembeli',
            'route' => 'partner.chat',
            'iconBg' => 'bg-emerald-50 text-emerald-600',
            'icon' => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
        ],
    ];

    $rp = fn($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $max = max(1, $report['max']);
    $step = count($report['chart']) > 12 ? (int) ceil(count($report['chart']) / 12) : 1;
@endphp

@section('content')
    {{-- Header --}}
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Halo, {{ auth()->user()->name }} 👋</h1>
            <p class="mt-2 text-slate-500">Ringkasan toko <span
                    class="font-semibold text-slate-700">{{ auth()->user()->store_name }}</span> hari ini.</p>
        </div>

        <button type="button" data-open-create
            class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">
            <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2.2"
                stroke-linecap="round" aria-hidden="true">
                <path d="M12 5v14M5 12h14" />
            </svg>
            Tambah Produk
        </button>
    </div>

    {{-- Pengingat restock --}}
    @if ($pendingRestock > 0)
        <a href="{{ route('partner.restock') }}"
            class="mt-8 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-blue-100 bg-blue-50/70 px-5 py-4 transition hover:bg-blue-50">
            <p class="text-sm text-slate-700">
                <span class="font-semibold text-slate-900">{{ $pendingRestock }} pembeli</span> menunggu kabar produk
                tersedia kembali.
            </p>
            <span class="text-sm font-semibold text-blue-700">Kirim notifikasi →</span>
        </a>
    @endif

    {{-- Kartu statistik --}}
    <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
        @foreach ($cards as $c)
            <a href="{{ route($c['route']) }}"
                class="group rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-blue-200 hover:shadow-md">
                <span class="grid size-11 place-items-center rounded-xl {{ $c['iconBg'] }}">
                    <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $c['icon'] !!}</svg>
                </span>
                <p class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900">{{ $c['value'] }}</p>
                <p class="mt-1 text-sm font-semibold text-slate-700">{{ $c['label'] }}</p>
                <p class="mt-0.5 text-xs text-slate-400">{{ $c['hint'] }}</p>
            </a>
        @endforeach
    </div>

    {{-- ===== LAPORAN PENJUALAN ===== --}}
    <section class="mt-10 rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-extrabold text-slate-900">Laporan Penjualan</h2>
                <p class="mt-1 text-sm text-slate-500">{{ $report['label'] }} &middot; {{ $report['range'] }}</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                {{-- Pilih periode --}}
                <div class="inline-flex rounded-xl bg-slate-100 p-1">
                    @foreach (\App\Services\SalesReport::PERIODS as $key => $label)
                        <a href="{{ route('partner.dashboard', ['period' => $key]) }}"
                            class="rounded-lg px-3.5 py-1.5 text-sm font-semibold transition {{ $report['period'] === $key ? 'bg-white text-blue-700 shadow-sm' : 'text-slate-500 hover:text-slate-800' }}">
                            {{ ucfirst($key) }}
                        </a>
                    @endforeach
                </div>

                {{-- Export --}}
                <a href="{{ route('partner.dashboard.export', ['format' => 'pdf', 'period' => $report['period']]) }}"
                    class="rounded-xl border border-red-200 px-4 py-2 text-sm font-semibold text-red-600 transition hover:bg-red-50">Export
                    PDF</a>
                <a href="{{ route('partner.dashboard.export', ['format' => 'excel', 'period' => $report['period']]) }}"
                    class="rounded-xl border border-emerald-200 px-4 py-2 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-50">Export
                    Excel</a>
            </div>
        </div>

        {{-- Ringkasan --}}
        <div class="mt-6 grid gap-4 sm:grid-cols-3">
            <div class="rounded-xl bg-blue-50/70 p-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-blue-900/60">Total Pendapatan</p>
                <p class="mt-1 text-2xl font-extrabold text-blue-700">{{ $rp($report['revenue']) }}</p>
            </div>
            <div class="rounded-xl bg-slate-50 p-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pesanan Selesai</p>
                <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ $report['orders'] }}</p>
            </div>
            <div class="rounded-xl bg-slate-50 p-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Rata-rata / Pesanan</p>
                <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ $rp($report['average']) }}</p>
            </div>
        </div>

        {{-- Grafik batang --}}
        <div class="mt-8">
            @if ($report['revenue'] <= 0)
                <p class="rounded-xl border border-dashed border-slate-200 py-12 text-center text-sm text-slate-400">
                    Belum ada pendapatan pada periode ini.
                </p>
            @else
                <div class="flex h-56 items-end gap-1.5">
                    @foreach ($report['chart'] as $i => $c)
                        <div class="group relative flex h-full flex-1 flex-col justify-end">
                            <span
                                class="pointer-events-none absolute -top-7 left-1/2 hidden -translate-x-1/2 whitespace-nowrap rounded-md bg-slate-900 px-2 py-1 text-[11px] text-white group-hover:block">
                                {{ $c['label'] }}: {{ $rp($c['total']) }}
                            </span>
                            <div class="w-full rounded-t-md bg-blue-500/80 transition group-hover:bg-blue-600"
                                style="height: {{ $c['total'] > 0 ? max(3, round(($c['total'] / $max) * 100)) : 0 }}%"></div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-2 flex gap-1.5">
                    @foreach ($report['chart'] as $i => $c)
                        <span
                            class="flex-1 text-center text-[10px] text-slate-400">{{ $i % $step === 0 ? $c['label'] : '' }}</span>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- ===== PRODUK SERING HABIS ===== --}}
    <section class="mt-8 overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm">
        <div class="flex items-center justify-between px-6 py-5">
            <div>
                <h2 class="text-xl font-extrabold text-slate-900">Produk Sering Habis</h2>
                <p class="mt-1 text-sm text-slate-500">Berdasarkan 90 hari terakhir.</p>
            </div>
            <a href="{{ route('partner.products') }}"
                class="text-sm font-semibold text-blue-700 hover:text-blue-900">Kelola stok →</a>
        </div>

        @if (count($frequentOut) === 0)
            <p class="border-t border-slate-100 px-6 py-10 text-center text-sm text-slate-400">Belum ada produk yang
                tercatat habis.</p>
        @else
            <div class="overflow-x-auto border-t border-slate-100">
                <table class="w-full min-w-[560px] text-left text-sm">
                    <thead>
                        <tr class="bg-blue-50/70 text-xs font-semibold uppercase tracking-wider text-blue-900/70">
                            <th class="px-6 py-3">#</th>
                            <th class="px-4 py-3">Produk</th>
                            <th class="px-4 py-3">Kali Habis</th>
                            <th class="px-4 py-3">Terakhir Habis</th>
                            <th class="px-6 py-3">Status Sekarang</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($frequentOut as $i => $o)
                            <tr>
                                <td class="px-6 py-3 text-slate-400">{{ $i + 1 }}</td>
                                <td class="px-4 py-3 font-semibold text-slate-900">{{ $o['name'] }}</td>
                                <td class="px-4 py-3 text-slate-700">{{ $o['times'] }}x</td>
                                <td class="px-4 py-3 text-slate-500">{{ $o['last_at'] }}</td>
                                <td class="px-6 py-3">
                                    <span
                                        class="rounded-full px-3 py-1 text-xs font-semibold ring-1 {{ $o['is_out'] ? 'bg-slate-100 text-slate-500 ring-slate-200' : 'bg-emerald-50 text-emerald-700 ring-emerald-100' }}">
                                        {{ $o['is_out'] ? 'Habis' : 'Tersedia' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    {{-- Pop-up tambah/edit produk (sama dengan halaman Kelola Produk) --}}
    @include('partner.partials.product-modal')
@endsection
