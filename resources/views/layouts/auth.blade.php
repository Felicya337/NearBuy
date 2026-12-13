<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'NearBuy by Del Food')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-white font-sans text-brand-900 antialiased">

    <header class="px-4 py-5 sm:px-6 lg:px-10">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
            <svg viewBox="0 0 24 24" class="size-8 text-brand-600" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 3 22 20H2L12 3Z" />
            </svg>
            <span class="leading-tight">
                <span class="block text-lg font-extrabold">NearBuy</span>
                <span class="block text-[10px] font-semibold text-brand-600">by Del Food</span>
            </span>
        </a>
    </header>

    <main class="px-4 pb-16">
        <div
            class="mx-auto mt-2 w-full max-w-xl rounded-md border border-brand-100 bg-white p-6 shadow-[0_20px_40px_-28px_rgba(29,95,240,.5)] sm:p-10">
            @include('auth._alerts')
            @yield('content')
        </div>
    </main>

</body>

</html>
