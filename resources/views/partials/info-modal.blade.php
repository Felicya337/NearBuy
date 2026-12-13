@php
    $panels = [
        'tentang' => [
            'title' => 'Tentang Kami',
            'subtitle' => 'NearBuy by Del Food',
            'icon' => '<circle cx="12" cy="12" r="9" /><path d="M12 11v5M12 8h.01" />',
            'intro' => 'NearBuy menghubungkan pembeli dengan toko kelontong terdekat.',
            'numbered' => false,
            'items' => [
                ['Cek stok pasti', 'Lihat ketersediaan barang sebelum berangkat ke toko.'],
                ['Chat langsung', 'Tanya dan pesan langsung ke pemilik toko.'],
                ['Dukung toko lokal', 'Bantu toko kelontong di sekitarmu tetap ramai.'],
            ],
        ],
        'cara-kerja' => [
            'title' => 'Cara Kerja',
            'subtitle' => 'Empat langkah mudah',
            'icon' => '<path d="M9 6h11M9 12h11M9 18h11M4 6h.01M4 12h.01M4 18h.01" />',
            'intro' => 'Dari mencari toko sampai mengambil pesanan, semuanya dalam satu tempat.',
            'numbered' => true,
            'items' => [
                ['Cari toko', 'Temukan toko kelontong terdekat dari lokasimu.'],
                ['Cek stok', 'Pastikan barang yang kamu butuhkan tersedia.'],
                ['Berkomunikasi', 'Hubungi pemilik toko untuk memesan.'],
                ['Ambil pesanan', 'Ambil pesananmu langsung di toko.'],
            ],
        ],
    ];
@endphp

<div id="info-modal" class="modal fixed inset-0 z-50 flex items-end justify-center sm:items-center sm:p-4" role="dialog"
    aria-modal="true" aria-hidden="true">

    <div class="absolute inset-0 bg-brand-900/50 backdrop-blur-sm" data-info-close></div>

    <div class="modal-panel relative w-full max-w-lg overflow-hidden rounded-t-2xl bg-white shadow-2xl sm:rounded-md">

        @foreach ($panels as $key => $p)
            <section data-info-panel="{{ $key }}" hidden>
                {{-- Header biru --}}
                <div class="relative bg-gradient-to-br from-brand-600 to-brand-800 px-6 py-6 text-white sm:px-8">
                    <button type="button" data-info-close aria-label="Tutup"
                        class="absolute right-3 top-3 grid size-9 place-items-center rounded-full text-white/80 transition hover:bg-white/15 hover:text-white">
                        <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" aria-hidden="true">
                            <path d="M6 6l12 12M18 6 6 18" />
                        </svg>
                    </button>

                    <div class="flex items-center gap-4">
                        <span
                            class="grid size-12 shrink-0 place-items-center rounded-xl bg-white/15 ring-1 ring-white/25">
                            <svg viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">{!! $p['icon'] !!}</svg>
                        </span>
                        <div>
                            <h2 id="info-title-{{ $key }}" class="text-xl font-extrabold sm:text-2xl">
                                {{ $p['title'] }}</h2>
                            <p class="text-sm font-medium text-brand-100">{{ $p['subtitle'] }}</p>
                        </div>
                    </div>
                </div>

                {{-- Isi --}}
                <div class="max-h-[60dvh] overflow-y-auto overscroll-contain px-6 py-6 sm:px-8">
                    <p class="text-sm leading-relaxed text-brand-800/90 sm:text-base">{{ $p['intro'] }}</p>

                    <ul class="mt-5 space-y-3">
                        @foreach ($p['items'] as $i => $item)
                            <li class="info-item flex gap-3 rounded-md border border-brand-100 bg-brand-50/60 p-3.5"
                                style="--i: {{ $i }}">
                                <span
                                    class="grid size-8 shrink-0 place-items-center rounded-full bg-brand-600 text-sm font-bold text-white">
                                    @if ($p['numbered'])
                                        {{ $i + 1 }}
                                    @else
                                        <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor"
                                            stroke-width="3" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <path d="m5 12 5 5L20 7" />
                                        </svg>
                                    @endif
                                </span>
                                <div>
                                    <p class="font-bold text-brand-900">{{ $item[0] }}</p>
                                    <p class="text-sm text-brand-800/80">{{ $item[1] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Tombol --}}
                <div class="flex flex-col-reverse gap-3 border-t border-brand-100 px-6 py-4 sm:flex-row sm:px-8">
                    <button type="button" data-info-close data-info-focus
                        class="btn btn-blue-outline flex-1 text-center">Tutup</button>
                    @guest
                        <a href="{{ route('register') }}" data-open-register="buyer"
                            class="btn btn-blue flex-1 text-center">Daftar Sekarang</a>
                    @endguest
                </div>
            </section>
        @endforeach
    </div>
</div>
