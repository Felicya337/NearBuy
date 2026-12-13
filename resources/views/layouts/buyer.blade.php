<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title', 'NearBuy by Del Food')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen flex-col overflow-x-hidden bg-white font-sans text-brand-900 antialiased">

    {{-- Menghitung notifikasi yang belum dibaca --}}
    @php
        $unreadNotif = auth()->user()->unreadNotifications()->count();
    @endphp

    {{-- ===================== NAVBAR PEMBELI ===================== --}}
    <header class="sticky top-0 z-40 border-b border-brand-100 bg-white/90 backdrop-blur">

        <div class="mx-auto flex w-full max-w-[92rem] items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-10">

            {{-- Logo --}}
            <a href="{{ route('buyer.dashboard') }}" class="flex shrink-0 items-center gap-2.5 sm:gap-3">
                <svg viewBox="0 0 24 24" class="size-7 text-brand-600 sm:size-8" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 3 22 20H2L12 3Z" />
                </svg>

                <span class="leading-tight">
                    <span class="block text-base font-extrabold text-brand-900 sm:text-lg">NearBuy</span>
                    <span class="block text-[10px] font-semibold text-brand-600">by Del Food</span>
                </span>
            </a>

            {{-- Menu kanan --}}
            <div class="flex min-w-0 items-center gap-2 text-sm font-medium sm:gap-4 xl:gap-6">

                {{-- Menu teks desktop --}}
                <a href="#tentang" data-open-info="tentang" class="hidden hover:text-brand-600 lg:inline">
                    Tentang Kami
                </a>

                <a href="#cara-kerja" data-open-info="cara-kerja" class="hidden hover:text-brand-600 lg:inline">
                    Cara Kerja
                </a>

                {{-- Pencarian desktop --}}
                <form method="GET" action="{{ route('buyer.dashboard') }}" role="search" class="hidden lg:block">
                    <label for="nav-search" class="sr-only">Cari toko atau produk</label>

                    <input id="nav-search" type="search" name="q" value="{{ request('q') }}"
                        placeholder="Cari toko / kata kunci…" enterkeyhint="search"
                        class="w-52 rounded-md border border-brand-200 px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100 xl:w-80">
                </form>

                {{-- Keranjang --}}
                <a href="{{ route('buyer.cart') }}" class="inline-flex items-center gap-2 hover:text-brand-600"
                    aria-label="Keranjang">

                    <svg viewBox="0 0 24 24" class="size-6 sm:hidden" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="9" cy="20" r="1.5" />
                        <circle cx="18" cy="20" r="1.5" />
                        <path d="M2 3h3l2.7 12.4a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.5L21 8H6" />
                    </svg>

                    <span class="hidden sm:inline">Keranjang</span>

                    <span id="nav-cart-count"
                        class="grid min-w-6 place-items-center rounded-full bg-brand-600 px-1.5 py-0.5 text-xs font-bold leading-none text-white">
                        {{ $cartCount ?? 0 }}
                    </span>
                </a>

                {{-- Profil Pembeli desktop --}}
                <details class="group relative hidden lg:block" data-dropdown>

                    <summary
                        class="flex cursor-pointer list-none items-center gap-1.5 rounded-md px-2 py-2 hover:bg-brand-50 [&::-webkit-details-marker]:hidden">

                        Profil Pembeli

                        <svg viewBox="0 0 24 24" class="size-4 transition group-open:rotate-180" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </summary>

                    <div
                        class="absolute right-0 mt-2 w-56 overflow-hidden rounded-xl border border-slate-200 bg-white py-1.5 shadow-lg">

                        <p class="truncate px-4 py-2 text-xs text-slate-500">
                            {{ auth()->user()->name }}
                        </p>

                        <a href="{{ route('buyer.orders') }}" class="block px-4 py-2.5 hover:bg-brand-50">
                            Pesanan Saya
                        </a>

                        {{-- Pesan --}}
                        <a href="{{ route('buyer.chat') }}"
                            class="flex items-center justify-between px-4 py-2.5 hover:bg-brand-50">

                            Pesan

                            @if (($unreadChat ?? 0) > 0)
                                <span
                                    class="rounded-full bg-brand-600 px-1.5 py-0.5 text-[11px] font-bold leading-none text-white">
                                    {{ $unreadChat }}
                                </span>
                            @endif
                        </a>

                        {{-- Notifikasi --}}
                        <a href="{{ route('buyer.notifications') }}"
                            class="flex items-center justify-between px-4 py-2.5 hover:bg-brand-50">

                            Notifikasi

                            @if ($unreadNotif > 0)
                                <span
                                    class="rounded-full bg-brand-600 px-1.5 py-0.5 text-[11px] font-bold leading-none text-white">
                                    {{ $unreadNotif }}
                                </span>
                            @endif
                        </a>

                        <div class="my-1.5 border-t border-slate-100"></div>

                        {{-- Logout --}}
                        <form method="POST" action="{{ route('logout') }}"
                            onsubmit="return confirm('Yakin ingin keluar?')">

                            @csrf

                            <button type="submit"
                                class="flex w-full items-center gap-2 px-4 py-2.5 text-left font-semibold text-red-600 hover:bg-red-50">

                                <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                    <path d="m16 17 5-5-5-5" />
                                    <path d="M21 12H9" />
                                </svg>

                                Keluar
                            </button>
                        </form>

                    </div>
                </details>

                {{-- Hamburger mobile/tablet --}}
                <button type="button" data-menu-toggle aria-label="Buka menu" aria-expanded="false"
                    aria-controls="mobile-menu"
                    class="grid size-10 shrink-0 place-items-center rounded-md hover:bg-brand-50 lg:hidden">

                    <svg viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                </button>

            </div>
        </div>

        {{-- Panel menu mobile/tablet --}}
        <div id="mobile-menu" hidden
            class="max-h-[calc(100dvh-4.5rem)] overflow-y-auto border-t border-brand-100 px-4 py-4 sm:px-6 lg:hidden">

            <form method="GET" action="{{ route('buyer.dashboard') }}" role="search" class="mx-auto max-w-xl">

                <label for="mobile-search" class="sr-only">Cari toko atau produk</label>

                <div class="flex gap-2">

                    <input id="mobile-search" type="search" name="q" value="{{ request('q') }}"
                        placeholder="Cari toko / kata kunci…" enterkeyhint="search"
                        class="min-w-0 flex-1 rounded-md border border-brand-200 px-3 py-2.5 text-base outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100 sm:text-sm">

                    <button type="submit"
                        class="shrink-0 rounded-md bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white">
                        Cari
                    </button>

                </div>
            </form>

            <nav class="mx-auto mt-3 flex max-w-xl flex-col text-sm font-medium">

                <p class="px-2 pb-1 pt-2 text-xs text-slate-500">
                    Halo, {{ auth()->user()->name }}
                </p>

                <a href="{{ route('buyer.orders') }}" class="rounded-md px-2 py-3 hover:bg-brand-50">
                    Pesanan Saya
                </a>

                {{-- Pesan --}}
                <a href="{{ route('buyer.chat') }}"
                    class="flex items-center justify-between rounded-md px-2 py-3 hover:bg-brand-50">

                    Pesan

                    @if (($unreadChat ?? 0) > 0)
                        <span
                            class="rounded-full bg-brand-600 px-1.5 py-0.5 text-[11px] font-bold leading-none text-white">
                            {{ $unreadChat }}
                        </span>
                    @endif
                </a>

                {{-- Notifikasi mobile --}}
                <a href="{{ route('buyer.notifications') }}"
                    class="flex items-center justify-between rounded-md px-2 py-3 hover:bg-brand-50">

                    Notifikasi

                    @if ($unreadNotif > 0)
                        <span
                            class="rounded-full bg-brand-600 px-1.5 py-0.5 text-[11px] font-bold leading-none text-white">
                            {{ $unreadNotif }}
                        </span>
                    @endif
                </a>

                <a href="#tentang" data-open-info="tentang" class="rounded-md px-2 py-3 hover:bg-brand-50">
                    Tentang Kami
                </a>

                <a href="#cara-kerja" data-open-info="cara-kerja" class="rounded-md px-2 py-3 hover:bg-brand-50">
                    Cara Kerja
                </a>

                {{-- Logout --}}
                <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Yakin ingin keluar?')"
                    class="mt-2 border-t border-brand-100 pt-2">

                    @csrf

                    <button type="submit"
                        class="w-full rounded-md px-2 py-3 text-left font-semibold text-red-600 hover:bg-red-50">
                        Keluar
                    </button>
                </form>

            </nav>
        </div>

    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="mx-auto w-full max-w-[92rem] px-4 pb-10 sm:px-6 lg:px-10">

        <div class="border-t border-brand-100 pt-6 text-sm leading-relaxed text-brand-800/80">

            NearBuy by Del Food •

            <a href="#tentang" data-open-info="tentang" class="hover:text-brand-600">
                Tentang Kami
            </a>

            • Bantuan • Kontak • © {{ date('Y') }}

        </div>
    </footer>

    {{-- Modal informasi --}}
    @include('partials.buyer-info-modal')

    {{-- Dropdown profil + popup Tentang Kami / Cara Kerja --}}
    <script>
        (function() {
            var OPEN = ['hidden'];
            var lastFocus = null;

            function getModal() {
                return document.getElementById('buyer-info-modal');
            }

            function closeDropdowns() {
                document.querySelectorAll('[data-dropdown][open]').forEach(function(d) {
                    d.removeAttribute('open');
                });
            }

            function showModal(key) {
                var modal = getModal();
                if (!modal) return;

                var found = false;

                modal.querySelectorAll('[data-info-panel]').forEach(function(p) {
                    var match = p.getAttribute('data-info-panel') === key;
                    p.hidden = !match;
                    if (match) found = true;
                });

                if (!found) return;

                var menu = document.getElementById('mobile-menu');
                var toggle = document.querySelector('[data-menu-toggle]');

                if (menu) menu.hidden = true;
                if (toggle) toggle.setAttribute('aria-expanded', 'false');

                closeDropdowns();

                lastFocus = document.activeElement;

                modal.classList.remove('hidden');
                modal.classList.add('flex');
                modal.setAttribute('aria-hidden', 'false');

                document.body.style.overflow = 'hidden';

                var btn = modal.querySelector('[data-info-panel="' + key + '"] [data-info-focus]');
                if (btn) btn.focus();
            }

            function hideModal() {
                var modal = getModal();
                if (!modal) return;

                modal.classList.add('hidden');
                modal.classList.remove('flex');
                modal.setAttribute('aria-hidden', 'true');

                document.body.style.overflow = '';

                if (lastFocus && lastFocus.focus) lastFocus.focus();
            }

            document.addEventListener('click', function(e) {
                var opener = e.target.closest && e.target.closest('[data-open-info]');

                if (opener) {
                    e.preventDefault();
                    e.stopPropagation();
                    showModal(opener.getAttribute('data-open-info'));
                    return;
                }

                if (e.target.closest && e.target.closest('[data-info-close]')) {
                    e.preventDefault();
                    e.stopPropagation();
                    hideModal();
                    return;
                }

                document.querySelectorAll('[data-dropdown][open]').forEach(function(d) {
                    if (!d.contains(e.target)) d.removeAttribute('open');
                });
            }, true);

            document.addEventListener('keydown', function(e) {
                if (e.key !== 'Escape') return;

                closeDropdowns();

                var modal = getModal();

                if (modal && !modal.classList.contains('hidden')) {
                    hideModal();
                }
            });
        })();
    </script>

</body>

</html>
