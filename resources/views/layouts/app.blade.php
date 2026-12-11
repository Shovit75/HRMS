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
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">

        @stack('styles')
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="hrms-app-shell min-h-screen">
            @include('layouts.navigation')

            <div class="flex min-h-[calc(100vh-4rem)] flex-col lg:flex-row">
                <x-sidebar />

                <main class="min-w-0 flex-1">
                    @isset($header)
                        <div class="hrms-page-header">
                            <div class="mx-auto max-w-[1600px] px-4 py-5 sm:px-6 lg:px-8">
                                {{ $header }}
                            </div>
                        </div>
                    @endisset

                    <div class="hrms-page-content">
                        {{ $slot }}
                    </div>
                </main>
            </div>
        </div>

        <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

        @stack('scripts')

    </body>
</html>
