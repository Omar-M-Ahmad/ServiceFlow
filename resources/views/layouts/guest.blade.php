<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sign in') — ServiceFlow</title>
    <script>
        (function () {
            const theme = localStorage.getItem('sf-theme');
            if (theme === 'dark') {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    @php
        $viteManifest = json_decode(file_get_contents(public_path('build/manifest.json')), true);
        $appCss = $viteManifest['resources/css/app.css']['file'] ?? null;
        $appJs = $viteManifest['resources/js/app.js']['file'] ?? null;
    @endphp
    @if ($appCss)
        <link rel="stylesheet" href="{{ '/build/' . $appCss }}">
    @endif
    @if ($appJs)
        <script type="module" src="{{ '/build/' . $appJs }}"></script>
    @endif
</head>
<body class="min-h-full bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100">
    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-10">
        <div class="mb-6 flex w-full max-w-md items-center justify-between">
            <a href="{{ route('landing') }}" class="focus:outline-none">
                <x-logo />
            </a>
            <x-theme-toggle />
        </div>

        <div class="w-full max-w-md rounded-2xl border border-slate-200/80 bg-white p-7 shadow-xs dark:border-slate-800 dark:bg-slate-900">
            @yield('content')
        </div>

        <p class="mt-6 text-xs text-slate-500 dark:text-slate-400">
            ServiceFlow &middot; Manage every customer request. Deliver every service.
        </p>
    </div>
</body>
</html>
