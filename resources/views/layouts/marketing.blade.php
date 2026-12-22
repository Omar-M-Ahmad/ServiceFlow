<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ServiceFlow — Manage every customer request. Deliver every service.')</title>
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
<body class="bg-white text-slate-900 dark:bg-slate-950 dark:text-slate-100">
    <header class="sticky top-0 z-40 border-b border-slate-200/70 bg-white/90 backdrop-blur-md dark:border-slate-800/80 dark:bg-slate-950/90">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <a href="{{ route('landing') }}" class="focus:outline-none">
                <x-logo />
            </a>

            <nav class="hidden items-center gap-7 text-sm font-medium text-slate-600 md:flex dark:text-slate-400">
                <a href="#problem" class="hover:text-slate-900 dark:hover:text-white">Why ServiceFlow</a>
                <a href="#features" class="hover:text-slate-900 dark:hover:text-white">Features</a>
                <a href="#roles" class="hover:text-slate-900 dark:hover:text-white">How It Works</a>
            </nav>

            <div class="flex items-center gap-2.5">
                <x-theme-toggle />
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex h-9 items-center rounded-lg bg-indigo-600 px-4 text-sm font-medium text-white transition hover:bg-indigo-700">
                        Open Workspace
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex h-9 items-center rounded-lg px-3 text-sm font-medium text-slate-700 transition hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">
                        Sign in
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex h-9 items-center rounded-lg bg-indigo-600 px-4 text-sm font-medium text-white transition hover:bg-indigo-700">
                        Get Started
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="border-t border-slate-200/80 bg-slate-50 py-10 dark:border-slate-800 dark:bg-slate-950">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-4 sm:flex-row sm:px-6 lg:px-8">
            <x-logo />
            <p class="text-xs text-slate-500 dark:text-slate-400">
                &copy; {{ now()->year }} ServiceFlow. Built for modern service teams.
            </p>
            <div class="flex items-center gap-5 text-xs font-medium text-slate-600 dark:text-slate-400">
                <a href="{{ route('login') }}" class="hover:text-slate-900 dark:hover:text-white">Sign in</a>
                <a href="{{ route('register') }}" class="hover:text-slate-900 dark:hover:text-white">Customer Portal</a>
            </div>
        </div>
    </footer>
</body>
</html>
