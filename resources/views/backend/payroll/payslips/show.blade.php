<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">Payslip · {{ $item->run->periodLabel() }}</h2>
            <div class="flex gap-2">
                <button type="button" onclick="window.print()" class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Print payslip</button>
                @if (auth()->user()->hasAnyRole(['Admin', 'HR']))
                    <a href="{{ route('payroll.runs.show', $item->run) }}" class="rounded-md bg-gray-600 px-4 py-2 text-white hover:bg-gray-700">Back to payroll run</a>
                @else
                    <a href="{{ route('payroll.payslips.index') }}" class="rounded-md bg-gray-600 px-4 py-2 text-white hover:bg-gray-700">My payslips</a>
                @endif
            </div>
        </div>
    </x-slot>
    <div class="py-2"><div class="mx-auto max-w-5xl sm:px-6 lg:px-8">
        <article class="payslip rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800 sm:p-10">
            <header class="flex flex-col gap-2 border-b border-gray-200 pb-5 dark:border-gray-700 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <p class="text-sm uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ config('app.name') }}</p>
                    <h1 class="mt-1 text-2xl font-bold text-gray-900 dark:text-gray-100">Salary slip</h1>
                    <p class="mt-1 text-gray-600 dark:text-gray-300">{{ $item->run->periodLabel() }}</p>
                </div>
                <div class="text-sm text-gray-700 dark:text-gray-300">
                    <p><span class="font-medium">Employee:</span> {{ $item->user->name }}</p>
                    <p><span class="font-medium">Email:</span> {{ $item->user->email }}</p>
                    <p><span class="font-medium">Work state:</span> {{ $item->policy_snapshot['state'] }}</p>
                    <p><span class="font-medium">Payroll status:</span> {{ $item->run->status }}</p>
                </div>
            </header>

            <div class="mt-6 grid gap-6 md:grid-cols-2">
                <section>
                    <h2 class="mb-3 text-lg font-semibold">Earnings</h2>
                    <dl class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach ($item->earning_lines as $label => $amount)
                            <div class="flex justify-between gap-4 py-2 text-sm"><dt>{{ $label }}</dt><dd>₹ {{ number_format((float) $amount, 2) }}</dd></div>
                        @endforeach
                        <div class="flex justify-between gap-4 py-3 font-semibold"><dt>Gross salary</dt><dd>₹ {{ number_format((float) $item->gross_salary, 2) }}</dd></div>
                    </dl>
                </section>
                <section>
                    <h2 class="mb-3 text-lg font-semibold">Deductions</h2>
                    <dl class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach ($item->deduction_lines as $label => $amount)
                            <div class="flex justify-between gap-4 py-2 text-sm"><dt>{{ $label }}</dt><dd>₹ {{ number_format((float) $amount, 2) }}</dd></div>
                        @endforeach
                        <div class="flex justify-between gap-4 py-3 font-semibold"><dt>Total deductions</dt><dd>₹ {{ number_format((float) $item->total_deductions, 2) }}</dd></div>
                    </dl>
                </section>
            </div>

            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                <div class="rounded-lg bg-blue-50 p-4 dark:bg-blue-900/30">
                    <p class="text-sm text-blue-800 dark:text-blue-200">Net pay</p>
                    <p class="mt-1 text-2xl font-bold text-blue-900 dark:text-blue-100">₹ {{ number_format((float) $item->net_salary, 2) }}</p>
                </div>
                <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-700/40">
                    <p class="text-sm text-gray-600 dark:text-gray-300">LOP days</p>
                    <p class="mt-1 text-xl font-semibold">{{ number_format((float) $item->lop_days, 2) }} / {{ $item->days_in_month }}</p>
                </div>
            </div>

            <section class="mt-7 border-t border-gray-200 pt-5 dark:border-gray-700">
                <h2 class="mb-3 text-lg font-semibold">Employer contributions (not deducted from net pay)</h2>
                <dl class="grid gap-2 sm:grid-cols-3">
                    @foreach ($item->employer_contribution_lines as $label => $amount)
                        <div class="rounded-md bg-gray-50 p-3 text-sm dark:bg-gray-700/40"><dt class="text-gray-600 dark:text-gray-300">{{ $label }}</dt><dd class="mt-1 font-semibold">₹ {{ number_format((float) $amount, 2) }}</dd></div>
                    @endforeach
                </dl>
            </section>
            <p class="mt-7 text-xs text-gray-500">This payslip reflects the payroll profile and state policy snapshot used for this run. Review statutory amounts with your payroll administrator.</p>
        </article>
    </div></div>
    @push('styles')
        <style>
            @media print {
                body { background: white !important; }
                body * { visibility: hidden; }
                .payslip, .payslip * { visibility: visible; }
                .payslip { position: absolute; inset: 0; width: 100%; box-shadow: none !important; color: black !important; background: white !important; }
            }
        </style>
    @endpush
</x-app-layout>
