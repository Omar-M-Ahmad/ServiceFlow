<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('description', 'ServiceFlow helps service businesses organize customer requests, assign work, track delivery, and keep every conversation in one workspace.')">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="robots" content="index, follow">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ServiceFlow">
    <meta property="og:title" content="@yield('title', 'ServiceFlow — Manage every customer request. Deliver every service.')">
    <meta property="og:description" content="@yield('description', 'Organize customer requests, assign work, and deliver every service from one workspace.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="@yield('title', 'ServiceFlow — Manage every customer request. Deliver every service.')">
    <meta name="twitter:description" content="@yield('description', 'Organize customer requests, assign work, and deliver every service from one workspace.')">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.svg') }}">
    <title>@yield('title', 'ServiceFlow — Manage every customer request. Deliver every service.')</title>
    <script type="application/ld+json">
        {
            "@@context": "https://schema.org",
            "@type": "SoftwareApplication",
            "name": "ServiceFlow",
            "applicationCategory": "BusinessApplication",
            "operatingSystem": "Web",
            "description": "A service request management platform and customer portal for service teams.",
            "url": "{{ url('/') }}"
        }
    </script>
    <script>
        (function () {
            const theme = localStorage.getItem('sf-theme');
            if (theme === 'dark') {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    @if (file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        @php
            $viteManifestPath = public_path('build/manifest.json');
            $viteManifest = is_file($viteManifestPath)
                ? json_decode(file_get_contents($viteManifestPath), true)
                : [];

            $appCss = $viteManifest['resources/css/app.css']['file'] ?? null;
            $appJs = $viteManifest['resources/js/app.js']['file'] ?? null;
        @endphp
        @if ($appCss)
            <link rel="stylesheet" href="{{ '/build/' . $appCss }}">
        @endif
        @if ($appJs)
            <script type="module" src="{{ '/build/' . $appJs }}"></script>
        @endif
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
                <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="inline-flex h-9 items-center rounded-lg bg-indigo-600 px-4 text-sm font-medium text-white transition hover:bg-indigo-700">
                    {{ auth()->check() ? 'Open Workspace' : 'Sign in' }}
                </a>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="border-t border-slate-200/80 bg-slate-50 py-10 dark:border-slate-800 dark:bg-slate-950">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-4 sm:flex-row sm:px-6 lg:px-8">
            <x-logo />
            <div class="text-center text-xs text-slate-500 dark:text-slate-400">
                <p>&copy; {{ now()->year }} ServiceFlow. Built for modern service teams.</p>
                <p class="mt-1.5">Designed &amp; Built by <a href="https://oma-portfolio-chi.vercel.app/" target="_blank" rel="noopener noreferrer" class="font-medium text-slate-600 transition hover:text-indigo-600 dark:text-slate-300 dark:hover:text-indigo-400">Omar Ahmad</a></p>
            </div>
            <div class="flex items-center gap-5 text-xs font-medium text-slate-600 dark:text-slate-400">
                <a href="{{ route('login') }}" class="hover:text-slate-900 dark:hover:text-white">Customer Portal</a>
            </div>
        </div>
    </footer>
</body>
</html>
