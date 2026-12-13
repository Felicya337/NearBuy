@php
    $loginUrl = Route::has('login') ? route('login') : '#';
    $registerUrl = Route::has('register') ? route('register') : '#';
@endphp

<header class="sticky top-0 z-40 border-b border-brand-100 bg-white/80 backdrop-blur-xl">
    <div class="mx-auto flex max-w-7xl items-center gap-4 px-4 py-3 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <span
                class="grid size-10 place-items-center rounded-xl bg-gradient-to-br from-brand-400 to-brand-700 shadow-[0_4px_0_#11348f]">
                <svg viewBox="0 0 24 24" class="size-5 text-white" fill="none" stroke="currentColor" stroke-width="2.2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 21s7-5.6 7-11a7 7 0 1 0-14 0c0 5.4 7 11 7 11Z" />
                    <circle cx="12" cy="10" r="2.5" />
                </svg>
            </span>
            <span class="leading-none">
                <span class="block text-lg font-extrabold text-brand-900">NearBuy</span>
                <span class="block text-[11px] font-medium text-brand-600">by Del Food</span>
            </span>
        </a>

        <nav class="ml-auto hidden items-center gap-7 text-sm font-semibold text-brand-900 lg:flex"
            aria-label="Menu utama">
            <a href="#tentang" class="hover:text-brand-600">Tentang Kami</a>
            <a href="#cara-kerja" class="hover:text-brand-600">Cara Kerja</a>
        </nav>

        <form action="{{ route('home') }}" method="GET" class="relative hidden w-72 md:block" role="search">
            <svg viewBox="0 0 24 24"
                class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-brand-400"
                fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                <circle cx="11" cy="11" r="7" />
                <path d="m20 20-3.5-3.5" />
            </svg>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari toko / kata kunci…"
                class="w-full rounded-xl border border-brand-200 bg-brand-50 py-2.5 pl-9 pr-3 text-sm placeholder:text-brand-400 focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-100 focus:outline-none">
        </form>

        <div class="ml-auto flex items-center gap-2 md:ml-0">
            <a href="{{ $loginUrl }}"
                class="hidden rounded-xl px-4 py-2.5 text-sm font-semibold text-brand-900 hover:bg-brand-100 sm:inline-block">Masuk</a>
            <a href="{{ $registerUrl }}" class="btn-3d btn-blue !px-4 !py-2.5">Daftar</a>
            <button type="button" data-menu-toggle aria-expanded="false" aria-label="Buka menu"
                class="grid size-10 place-items-center rounded-xl border border-brand-200 lg:hidden">
                <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2.2"
                    stroke-linecap="round" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16" />
                </svg>
            </button>
        </div>
    </div>

    <div data-menu class="hidden border-t border-brand-100 bg-white px-4 py-4 lg:hidden">
        <form action="{{ route('home') }}" method="GET" class="mb-3 md:hidden" role="search">
            <input type="search" name="q" placeholder="Cari toko / kata kunci…"
                class="w-full rounded-xl border border-brand-200 bg-brand-50 px-3 py-2.5 text-sm">
        </form>
        <a href="#tentang" class="block rounded-lg px-3 py-2 font-semibold hover:bg-brand-50">Tentang Kami</a>
        <a href="#cara-kerja" class="block rounded-lg px-3 py-2 font-semibold hover:bg-brand-50">Cara Kerja</a>
        <a href="{{ $loginUrl }}" class="block rounded-lg px-3 py-2 font-semibold hover:bg-brand-50">Masuk</a>
    </div>
</header>
