<footer class="border-t border-brand-100 bg-white">
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-8 md:grid-cols-3 md:items-center">

            <div class="space-y-2">
                <a href="{{ route('home') }}"
                    class="inline-flex items-center gap-2 text-xl font-extrabold tracking-tight text-brand-900">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-600 text-white">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" />
                            <circle cx="12" cy="10" r="2.5" />
                        </svg>
                    </span>
                    NearBuy
                </a>

                <p class="max-w-xs text-sm leading-6 text-brand-600">
                    Belanja lebih mudah, temukan toko kelontong terdekat dan kebutuhan harian Anda.
                </p>
            </div>

            <nav class="flex flex-wrap gap-x-6 gap-y-3 text-sm font-medium text-brand-800"
                aria-label="Footer Navigation">
                <a href="{{ route('home') }}#tentang" class="transition-colors hover:text-brand-500">Tentang Kami</a>
                <a href="{{ route('home') }}#fitur" class="transition-colors hover:text-brand-500">Fitur</a>
                <a href="{{ route('home') }}#kontak" class="transition-colors hover:text-brand-500">Kontak</a>
            </nav>

            <div class="md:text-right">
                <p class="text-sm font-medium text-brand-600">
                    &copy; {{ date('Y') }} NearBuy by Del Food.
                </p>
                <p class="mt-1 text-xs text-brand-400">
                    Dibuat untuk memudahkan belanja kebutuhan harian.
                </p>
            </div>
        </div>

        <div class="mt-8 border-t border-brand-100 pt-5">
            <p class="text-center text-xs text-brand-500">
                NearBuy — Belanja Dekat, Lebih Mudah.
            </p>
        </div>
    </div>
</footer>
