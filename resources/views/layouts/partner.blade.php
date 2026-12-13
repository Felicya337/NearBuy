<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Mitra | NearBuy')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    {{-- Set state sidebar sebelum render supaya tidak berkedip --}}
    <script>
        (function() {
            var d = document.documentElement;
            var desktop = window.matchMedia('(min-width:1024px)');
            var KEY = 'nearbuy.partner.sidebar';

            function initial() {
                if (!desktop.matches) return 'collapsed';
                try {
                    return localStorage.getItem(KEY) === 'collapsed' ? 'collapsed' : 'expanded';
                } catch (e) {
                    return 'expanded';
                }
            }

            d.dataset.sidebar = initial();

            window.NearBuySidebar = {
                toggle: function() {
                    var next = d.dataset.sidebar === 'collapsed' ? 'expanded' : 'collapsed';
                    d.dataset.sidebar = next;
                    // Simpan pilihan hanya di desktop
                    if (desktop.matches) {
                        try {
                            localStorage.setItem(KEY, next);
                        } catch (e) {}
                    }
                },
                close: function() {
                    if (!desktop.matches) d.dataset.sidebar = 'collapsed';
                }
            };

            // Reset saat ukuran layar melewati breakpoint
            desktop.addEventListener('change', function() {
                d.dataset.sidebar = initial();
            });

            window.addEventListener('load', function() {
                requestAnimationFrame(function() {
                    d.classList.add('sb-ready');
                });
            });
        })();
    </script>

    <style>
        :root {
            --sb-rail: 4.75rem;
            --sb-full: 18rem;
        }

        #sidebar {
            width: var(--sb-full);
        }

        #main-wrap {
            padding-left: var(--sb-rail);
        }

        #sb-backdrop {
            display: none;
        }

        /* Animasi hanya setelah halaman siap */
        .sb-ready #sidebar {
            transition: width .25s ease, box-shadow .25s ease;
        }

        .sb-ready #main-wrap {
            transition: padding-left .25s ease;
        }

        /* Collapsed */
        html[data-sidebar="collapsed"] #sidebar {
            width: var(--sb-rail);
        }

        html[data-sidebar="collapsed"] .sb-label {
            display: none;
        }

        html[data-sidebar="collapsed"] .sb-chevron {
            transform: rotate(180deg);
        }

        html[data-sidebar="collapsed"] .sb-logo,
        html[data-sidebar="collapsed"] .sb-profile {
            justify-content: center;
        }

        html[data-sidebar="collapsed"] .sb-profile {
            padding: 0;
            background: transparent;
        }

        html[data-sidebar="collapsed"] .sb-link {
            justify-content: center;
        }

        /* Mobile: sidebar yang terbuka menimpa konten */
        html[data-sidebar="expanded"] #sidebar {
            box-shadow: 0 25px 50px -12px rgb(0 0 0 / .45);
        }

        html[data-sidebar="expanded"] #sb-backdrop {
            display: block;
        }

        /* Desktop: konten ikut bergeser, tanpa backdrop */
        @media (min-width: 1024px) {
            #main-wrap {
                padding-left: var(--sb-full);
            }

            html[data-sidebar="collapsed"] #main-wrap {
                padding-left: var(--sb-rail);
            }

            html[data-sidebar="expanded"] #sidebar {
                box-shadow: none;
            }

            html[data-sidebar="expanded"] #sb-backdrop {
                display: none;
            }
        }
    </style>

    {{-- Samakan dengan layouts/app.blade.php --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

@php
    $icons = [
        'dashboard' =>
            'M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z',
        'product' => 'm21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9',
        'bell' =>
            'M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0',
        'chat' => 'M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12Z',
        'orders' =>
            'M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2Z',
        'logout' =>
            'M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75',
    ];

    $menus = [
        ['label' => 'Dashboard', 'route' => 'partner.dashboard', 'match' => 'partner.dashboard', 'icon' => 'dashboard'],
        [
            'label' => 'Kelola Produk',
            'route' => 'partner.products',
            'match' => 'partner.products*',
            'icon' => 'product',
        ],
        [
            'label' => 'Notifikasi Restock',
            'route' => 'partner.restock',
            'match' => 'partner.restock*',
            'icon' => 'bell',
        ],
        ['label' => 'Chat', 'route' => 'partner.chat', 'match' => 'partner.chat*', 'icon' => 'chat'],
        ['label' => 'Pesanan', 'route' => 'partner.orders', 'match' => 'partner.orders*', 'icon' => 'orders'],
    ];

    $user = auth()->user();

    $chatUnread = \App\Models\Message::whereNull('read_at')
        ->where('sender_id', '!=', $user->id)
        ->whereHas('conversation', fn($q) => $q->where('partner_id', $user->id))
        ->count();

    // Jumlah pesanan baru yang sedang diproses
    $newOrders = \App\Models\Order::where('partner_id', $user->id)->where('status', 'diproses')->count();

    $initial = strtoupper(mb_substr($user->store_name ?: $user->name, 0, 1));
@endphp

<body class="min-h-screen bg-slate-50 text-slate-800 antialiased"
    style="font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;">

    {{-- Latar gelap (hanya muncul di HP/tablet saat sidebar terbuka) --}}
    <div id="sb-backdrop" class="fixed inset-0 z-30 bg-slate-900/50 backdrop-blur-[1px]" aria-hidden="true"
        onclick="NearBuySidebar.close()"></div>

    {{-- SIDEBAR --}}
    <aside id="sidebar"
        class="fixed inset-y-0 left-0 z-40 flex h-screen flex-col overflow-hidden bg-gradient-to-b from-blue-950 via-blue-950 to-blue-900 text-blue-100">

        {{-- Logo --}}
        <div class="px-4 pb-5 pt-7">
            <a href="{{ route('partner.dashboard') }}" class="sb-logo flex items-center gap-3 px-0.5" title="NearBuy">
                <span
                    class="grid size-10 shrink-0 place-items-center rounded-xl bg-blue-500 shadow-lg shadow-blue-900/40">
                    <svg viewBox="0 0 24 24" class="size-6 text-white" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3 22 21H2L12 3Z" />
                    </svg>
                </span>
                <span class="sb-label leading-tight">
                    <span
                        class="block whitespace-nowrap text-lg font-extrabold tracking-tight text-white">NearBuy</span>
                    <span
                        class="block whitespace-nowrap text-[10px] font-medium uppercase tracking-widest text-blue-300">by
                        Del Food</span>
                </span>
            </a>
        </div>

        <div class="mx-4 border-t border-white/10"></div>

        {{-- Menu --}}
        <nav class="flex flex-1 flex-col gap-1 overflow-y-auto overflow-x-hidden px-4 py-5">
            <p class="sb-label mb-2 px-3 text-[11px] font-semibold uppercase tracking-widest text-blue-400/80">Menu</p>

            @foreach ($menus as $m)
                @php
                    $active = request()->routeIs($m['match']);
                    $url = Route::has($m['route']) ? route($m['route']) : '#';
                @endphp
                <a href="{{ $url }}" title="{{ $m['label'] }}"
                    class="sb-link group flex shrink-0 items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition
                    {{ $active
                        ? 'bg-white/10 text-white shadow-inner ring-1 ring-white/10'
                        : 'text-blue-200 hover:bg-white/5 hover:text-white' }}">
                    <svg viewBox="0 0 24 24"
                        class="size-5 shrink-0 {{ $active ? 'text-blue-300' : 'text-blue-400 group-hover:text-blue-300' }}"
                        fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <path d="{{ $icons[$m['icon']] }}" />
                    </svg>
                    <span class="sb-label whitespace-nowrap">{{ $m['label'] }}</span>

                    @if ($m['icon'] === 'chat')
                        <span data-chat-badge
                            class="sb-label ml-auto min-w-5 rounded-full bg-blue-500 px-1.5 py-0.5 text-center text-[11px] font-bold leading-none text-white {{ $chatUnread ? '' : 'hidden' }}">{{ $chatUnread }}</span>
                    @elseif ($m['icon'] === 'orders' && $newOrders > 0)
                        <span
                            class="sb-label ml-auto min-w-5 rounded-full bg-amber-500 px-1.5 py-0.5 text-center text-[11px] font-bold leading-none text-white">{{ $newOrders }}</span>
                    @elseif ($active)
                        <span class="sb-label ml-auto size-1.5 rounded-full bg-blue-400"></span>
                    @endif
                </a>
            @endforeach
        </nav>

        {{-- Profil + Ciutkan + Logout --}}
        <div class="border-t border-white/10 p-4">
            <div class="sb-profile flex items-center gap-3 rounded-xl bg-white/5 p-3"
                title="{{ $user->store_name ?: $user->name }}">
                <span
                    class="grid size-10 shrink-0 place-items-center rounded-full bg-blue-500 text-sm font-bold text-white">
                    {{ $initial }}
                </span>
                <div class="sb-label min-w-0">
                    <p class="truncate text-sm font-semibold text-white">{{ $user->store_name ?: $user->name }}</p>
                    <p class="truncate text-xs text-blue-300">{{ $user->email }}</p>
                </div>
            </div>

            <button type="button" onclick="NearBuySidebar.toggle()" title="Ciutkan / lebarkan menu"
                aria-label="Ciutkan atau lebarkan menu"
                class="sb-link mt-3 flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-blue-200 transition hover:bg-white/5 hover:text-white">
                <svg viewBox="0 0 24 24" class="sb-chevron size-5 shrink-0 text-blue-400 transition-transform"
                    fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <path d="m11 17-5-5 5-5" />
                    <path d="m18 17-5-5 5-5" />
                </svg>
                <span class="sb-label whitespace-nowrap">Perkecil menu</span>
            </button>

            <form method="POST" action="{{ route('logout') }}" class="mt-1">
                @csrf
                <button type="submit" title="Logout"
                    class="sb-link flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-blue-200 transition hover:bg-white/5 hover:text-white">
                    <svg viewBox="0 0 24 24" class="size-5 shrink-0 text-blue-400" fill="none" stroke="currentColor"
                        stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="{{ $icons['logout'] }}" />
                    </svg>
                    <span class="sb-label whitespace-nowrap">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- KONTEN --}}
    <div id="main-wrap" class="min-h-screen">
        <main class="min-w-0 px-5 py-8 sm:px-8 lg:px-12 lg:py-10">
            @if (session('status'))
                <div class="mb-6 rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-900">
                    {{ session('status') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        // Tutup sidebar dengan tombol Esc (HP/tablet)
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') NearBuySidebar.close();
        });
    </script>
</body>

</html>
