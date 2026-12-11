<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="color-scheme" content="light dark">
        <title>{{ config('app.name', 'HRMS') }} · People operations</title>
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
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="landing-shell min-h-screen overflow-hidden">
            <header class="relative z-10 mx-auto flex max-w-7xl items-center justify-between px-5 py-5 sm:px-8">
                <a href="{{ url('/') }}" class="flex items-center gap-3">
                    <span class="grid h-11 w-11 place-items-center rounded-2xl bg-blue-600 text-white shadow-lg shadow-blue-600/20">
                        <x-application-logo class="h-7 w-7 fill-current" />
                    </span>
                    <span class="text-base font-bold tracking-tight text-slate-900 dark:text-white">{{ config('app.name', 'HRMS') }}</span>
                </a>
                <div class="flex items-center gap-3">
                    <x-theme-toggle />
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">Open dashboard</a>
                    @else
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">Sign in</a>
                        @endif
                    @endauth
                </div>
            </header>

            <main>
                <section class="relative mx-auto grid max-w-7xl items-center gap-14 px-5 pb-20 pt-14 sm:px-8 sm:pt-20 lg:grid-cols-[1.05fr_0.95fr] lg:gap-16 lg:pb-28 lg:pt-24">
                    <div class="relative z-10">
                        <span class="inline-flex items-center gap-2 rounded-full border border-blue-200 bg-white/80 px-3.5 py-1.5 text-xs font-semibold uppercase tracking-[0.12em] text-blue-700 shadow-sm dark:border-blue-900 dark:bg-slate-900/80 dark:text-blue-300">
                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                            People operations, made clear
                        </span>
                        <h1 class="mt-7 max-w-3xl text-4xl font-extrabold leading-[1.08] tracking-tight text-slate-950 dark:text-white sm:text-5xl lg:text-6xl">
                            A calmer way to manage your
                            <span class="bg-gradient-to-r from-blue-600 to-indigo-500 bg-clip-text text-transparent dark:from-blue-400 dark:to-indigo-300">people and work.</span>
                        </h1>
                        <p class="mt-6 max-w-xl text-lg leading-8 text-slate-600 dark:text-slate-300">
                            Keep employee records, attendance, time off and monthly payroll together in one thoughtful workspace for your team.
                        </p>
                        <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                            @auth
                                <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:-translate-y-0.5 hover:bg-blue-700">
                                    Go to dashboard
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                                </a>
                            @else
                                @if (Route::has('login'))
                                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:-translate-y-0.5 hover:bg-blue-700">
                                        Sign in to your workspace
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                                    </a>
                                @endif
                            @endauth
                            <a href="#workspace" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white/70 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-white dark:border-slate-700 dark:bg-slate-900/70 dark:text-slate-200 dark:hover:bg-slate-800">Explore the workspace</a>
                        </div>
                        <div class="mt-10 flex flex-wrap items-center gap-x-6 gap-y-3 text-sm text-slate-500 dark:text-slate-400">
                            <span class="inline-flex items-center gap-2"><svg class="h-4 w-4 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 12 4 4L19 6"/></svg>Role-aware access</span>
                            <span class="inline-flex items-center gap-2"><svg class="h-4 w-4 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 12 4 4L19 6"/></svg>Clear, auditable workflows</span>
                        </div>
                    </div>

                    <div class="relative mx-auto w-full max-w-xl">
                        <div class="absolute -inset-8 rounded-[2.5rem] bg-gradient-to-br from-blue-200/70 via-indigo-100/40 to-cyan-100/60 blur-2xl dark:from-blue-900/30 dark:via-indigo-900/20 dark:to-cyan-900/20"></div>
                        <div class="relative overflow-hidden rounded-[1.75rem] border border-white/80 bg-white/90 p-5 shadow-2xl shadow-slate-900/10 backdrop-blur dark:border-slate-700 dark:bg-slate-900/90 dark:shadow-black/40 sm:p-7">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-5 dark:border-slate-800">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500 dark:text-slate-400">Team overview</p>
                                    <p class="mt-1 text-lg font-bold text-slate-900 dark:text-white">Your work, in focus</p>
                                </div>
                                <span class="grid h-10 w-10 place-items-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-950/70 dark:text-blue-300">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm7-1v6m-3-3h6"/></svg>
                                </span>
                            </div>
                            <div class="mt-5 grid grid-cols-2 gap-3">
                                <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-800/80">
                                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-blue-100 text-blue-700 dark:bg-blue-950 dark:text-blue-300"><svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm7-1v6m-3-3h6"/></svg></span>
                                    <p class="mt-4 text-sm font-semibold text-slate-900 dark:text-white">Employee records</p>
                                    <p class="mt-1 text-xs leading-5 text-slate-500 dark:text-slate-400">Keep teams and roles organized.</p>
                                </div>
                                <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-800/80">
                                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300"><svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 0 1 1 1v13H4V6a1 1 0 0 1 1-1zM8 15h3m-3 3h7"/></svg></span>
                                    <p class="mt-4 text-sm font-semibold text-slate-900 dark:text-white">Attendance & leave</p>
                                    <p class="mt-1 text-xs leading-5 text-slate-500 dark:text-slate-400">Review activity and requests.</p>
                                </div>
                                <div class="col-span-2 flex items-center justify-between rounded-2xl bg-blue-600 p-4 text-white sm:p-5">
                                    <div>
                                        <p class="text-sm font-semibold">Payroll, with clear controls</p>
                                        <p class="mt-1 text-xs text-blue-100">Review monthly totals and payslips.</p>
                                    </div>
                                    <svg class="h-8 w-8 text-blue-100" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M4 5h16M4 10h16M4 15h10m-10 4h10M18 15v4m-2-2h4"/></svg>
                                </div>
                            </div>
                            <div class="mt-5 flex items-center gap-3 rounded-xl border border-slate-100 px-4 py-3 dark:border-slate-800">
                                <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                                <p class="text-xs text-slate-600 dark:text-slate-300">A single, secure place for everyday HR work.</p>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="workspace" class="border-y border-slate-200/80 bg-white/65 py-14 dark:border-slate-800 dark:bg-slate-900/40 sm:py-16">
                    <div class="mx-auto max-w-7xl px-5 sm:px-8">
                        <div class="max-w-2xl">
                            <p class="text-xs font-bold uppercase tracking-[0.16em] text-blue-700 dark:text-blue-300">One connected workspace</p>
                            <h2 class="mt-3 text-2xl font-bold tracking-tight text-slate-950 dark:text-white sm:text-3xl">The essentials for a more organized team.</h2>
                            <p class="mt-3 leading-7 text-slate-600 dark:text-slate-300">A focused interface that keeps routine people operations straightforward for employees, HR and administrators.</p>
                        </div>
                        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            @foreach ([
                                ['01', 'Employee directory', 'Manage user records, roles, departments and designations.'],
                                ['02', 'Attendance', 'Record check-ins and review attendance history.'],
                                ['03', 'Leave management', 'Submit, review and track leave applications.'],
                                ['04', 'Monthly payroll', 'Configure payroll rules and review finalized payslips.'],
                            ] as [$number, $title, $description])
                                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg dark:border-slate-800 dark:bg-slate-900">
                                    <span class="text-xs font-bold tracking-[0.12em] text-blue-600 dark:text-blue-300">{{ $number }}</span>
                                    <h3 class="mt-5 text-base font-bold text-slate-900 dark:text-white">{{ $title }}</h3>
                                    <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-400">{{ $description }}</p>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>
            </main>

            <footer class="mx-auto flex max-w-7xl flex-col gap-2 px-5 py-7 text-xs text-slate-500 dark:text-slate-400 sm:flex-row sm:items-center sm:justify-between sm:px-8">
                <span>© {{ now()->year }} {{ config('app.name', 'HRMS') }}</span>
                <span>People operations, thoughtfully organized.</span>
            </footer>
        </div>
    </body>
</html>
