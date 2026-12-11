<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="color-scheme" content="light dark">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <script>
            (() => {
                const theme = localStorage.getItem('hrms-theme');
                const useDark = theme
                    ? theme === 'dark'
                    : window.matchMedia('(prefers-color-scheme: dark)').matches;
                document.documentElement.classList.toggle('dark', useDark);
            })();
        </script>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="guest-shell flex min-h-screen flex-col items-center justify-center px-4 py-12 sm:px-6">
            <div class="fixed right-4 top-4 z-20">
                <x-theme-toggle />
            </div>
            <div class="mb-6 text-center">
                <a href="/">
                    <x-application-logo class="mx-auto h-14 w-14 fill-current text-blue-600 dark:text-blue-400" />
                </a>
                <p class="mt-3 text-sm font-semibold tracking-wide text-slate-600 dark:text-slate-300">{{ config('app.name', 'HRMS') }}</p>
            </div>

            <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-xl shadow-slate-200/60 dark:border-slate-700 dark:bg-slate-900 dark:shadow-black/20 sm:p-8">
                {{ $slot }}
            </div>
            <p class="mt-6 text-center text-xs text-slate-500 dark:text-slate-400">Secure employee and workforce management</p>
        </div>
    </body>
</html>
