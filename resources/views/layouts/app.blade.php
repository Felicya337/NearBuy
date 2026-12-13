<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'NearBuy by Del Food')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen flex-col bg-white font-sans text-brand-900 antialiased">

    <header class="sticky top-0 z-40 border-b border-brand-100 bg-white/90 backdrop-blur">
        <div class="flex items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-10">

            {{-- Logo --}}
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <svg viewBox="0 0 24 24" class="size-8 text-brand-600" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 3 22 20H2L12 3Z" />
                </svg>
                <span class="leading-tight">
                    <span class="block text-lg font-extrabold text-brand-900">NearBuy</span>
                    <span class="block text-[10px] font-semibold text-brand-600">by Del Food</span>
                </span>
            </a>

            {{-- Menu kanan --}}
            <div class="flex items-center gap-3 text-sm font-medium sm:gap-6">
                <a href="#tentang" data-open-info="tentang" class="hidden hover:text-brand-600 md:inline">
                    Tentang Kami
                </a>

                <a href="#cara-kerja" data-open-info="cara-kerja" class="hidden hover:text-brand-600 md:inline">
                    Cara Kerja
                </a>

                <input type="search" placeholder="Cari toko / kata kunci…"
                    class="hidden w-56 rounded-md border border-brand-200 px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100 lg:block xl:w-80">

                {{-- Tombol Masuk --}}
                <a href="{{ Route::has('login') ? route('login') : '#' }}" data-open-login class="hover:text-brand-600">
                    Masuk
                </a>

                {{-- Tombol Daftar --}}
                <a href="{{ route('register') }}" data-open-register="buyer"
                    class="btn btn-blue-outline !px-4 !py-2 !text-sm">
                    Daftar
                </a>

                {{-- Hamburger (HP & tablet kecil) --}}
                <button type="button" data-menu-toggle aria-label="Buka menu" aria-expanded="false"
                    class="grid size-10 place-items-center rounded-md hover:bg-brand-50 md:hidden">
                    <svg viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Panel menu mobile --}}
        <div id="mobile-menu" hidden class="border-t border-brand-100 px-4 py-4 md:hidden">
            <input type="search" placeholder="Cari toko / kata kunci…"
                class="mb-3 w-full rounded-md border border-brand-200 px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">

            <nav class="flex flex-col text-sm font-medium">
                <a href="#tentang" data-open-info="tentang" class="rounded-md px-2 py-2.5 hover:bg-brand-50">
                    Tentang Kami
                </a>

                <a href="#cara-kerja" data-open-info="cara-kerja" class="rounded-md px-2 py-2.5 hover:bg-brand-50">
                    Cara Kerja
                </a>
            </nav>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="mx-auto w-full max-w-[92rem] px-4 pb-10 sm:px-6 lg:px-10">
        <div class="border-t border-brand-100 pt-6 text-sm text-brand-800/80">
            NearBuy by Del Food •
            <a href="#tentang" data-open-info="tentang" class="hover:text-brand-600">
                Tentang Kami
            </a> •
            Bantuan • Kontak • © {{ date('Y') }}
        </div>
    </footer>

    {{-- Modal informasi: tersedia untuk semua pengguna --}}
    @include('partials.info-modal')

    {{-- Modal pendaftaran dan login: hanya untuk pengguna yang belum login --}}
    @guest
        @include('partials.register-modal')
        @include('partials.login-modal')
    @endguest

</body>

</html>
