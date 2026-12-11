<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-medium text-blue-700 dark:text-blue-300">{{ now()->format('l, F j, Y') }}</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 dark:text-white">{{ __('Dashboard') }}</h1>
            </div>
            <p class="text-sm text-slate-500 dark:text-slate-400">Your people operations workspace</p>
        </div>
    </x-slot>

    <div class="py-2">
        <div class="mx-auto">
            <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-700 via-blue-600 to-indigo-600 px-6 py-8 text-white shadow-lg shadow-blue-900/10 sm:px-8 sm:py-10">
                <div class="relative z-10 max-w-2xl">
                    <p class="text-sm font-medium text-blue-100">Welcome back</p>
                    <h2 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">{{ Auth::user()->name }}</h2>
                    <p class="mt-3 max-w-xl leading-7 text-blue-100">Keep your employee information, attendance and time-off activity in sync from one place.</p>
                </div>
                <div class="pointer-events-none absolute -right-10 -top-20 h-72 w-72 rounded-full border-[36px] border-white/10"></div>
                <div class="pointer-events-none absolute -bottom-36 right-28 h-72 w-72 rounded-full border-[1px] border-white/15"></div>
            </section>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Quick access</h2>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Jump back into the work you need to do.</p>
                </div>
            </div>

            @php
                $isPayrollManager = Auth::user()->hasAnyRole(['Admin', 'HR']);
                $quickLinks = [
                    ['Attendance', 'Record or review attendance activity.', route('attendances.index'), 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9 2 2 4-4', 'blue'],
                    ['Leave applications', 'View requests and their current status.', route('leaves.index'), 'M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13H4V6a1 1 0 011-1zM8 15h3m-3 3h7', 'emerald'],
                    ['My payslips', 'Open your finalized monthly payslips.', route('payroll.payslips.index'), 'M7 3h7l5 5v13H7a2 2 0 01-2-2V5a2 2 0 012-2zM14 3v5h5M9 13h6m-6 4h6', 'violet'],
                ];

                if ($isPayrollManager) {
                    array_unshift($quickLinks, ['Employee directory', 'Manage employee records and team information.', route('users.index'), 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'amber']);
                    $quickLinks[] = ['Payroll runs', 'Prepare, review and finalize monthly payroll.', route('payroll.runs.index'), 'M4 5h16M4 10h16M4 15h10m-10 4h10M18 15v4m-2-2h4', 'blue'];
                }
            @endphp

            <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($quickLinks as [$title, $description, $href, $icon, $color])
                    @php
                        $iconClasses = match ($color) {
                            'emerald' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300',
                            'violet' => 'bg-violet-50 text-violet-700 dark:bg-violet-950/60 dark:text-violet-300',
                            'amber' => 'bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300',
                            default => 'bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300',
                        };
                    @endphp
                    <a href="{{ $href }}" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-blue-200 hover:shadow-md dark:border-slate-800 dark:bg-slate-900 dark:hover:border-blue-900">
                        <div class="flex items-start justify-between gap-4">
                            <span class="grid h-11 w-11 place-items-center rounded-xl {{ $iconClasses }}">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $icon }}"/></svg>
                            </span>
                            <svg class="mt-1 h-5 w-5 text-slate-400 transition group-hover:translate-x-1 group-hover:text-blue-600 dark:group-hover:text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                        </div>
                        <h3 class="mt-5 font-semibold text-slate-900 dark:text-white">{{ $title }}</h3>
                        <p class="mt-1 text-sm leading-6 text-slate-500 dark:text-slate-400">{{ $description }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
