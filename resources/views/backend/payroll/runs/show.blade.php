<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">Payroll · {{ $run->periodLabel() }}</h2>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">Status:
                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium {{ $run->status === 'Finalized' ? 'bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100' : 'bg-yellow-100 text-yellow-800 dark:bg-yellow-800 dark:text-yellow-100' }}">{{ $run->status }}</span>
                </p>
            </div>
            <div class="flex flex-col gap-2 sm:flex-row">
                @if ($run->status === 'Finalized')
                    <a href="{{ route('payroll.runs.export', $run) }}" class="rounded-md bg-green-700 px-4 py-2 text-center text-white hover:bg-green-800">Download salary register CSV</a>
                @else
                    <form method="POST" action="{{ route('payroll.runs.finalize', $run) }}" onsubmit="return confirm('Finalize this payroll run? Finalized amounts cannot be changed.');">
                        @csrf
                        <button type="submit" class="w-full rounded-md bg-green-700 px-4 py-2 text-white hover:bg-green-800">Finalize and lock</button>
                    </form>
                @endif
                <a href="{{ route('payroll.runs.index') }}" class="rounded-md bg-gray-600 px-4 py-2 text-center text-white hover:bg-gray-700">All runs</a>
            </div>
        </div>
    </x-slot>
    <div class="py-2"><div class="mx-auto sm:px-6 lg:px-8">
        <div class="mb-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ([
                'Gross payroll' => $totals->gross_total,
                'Employee deductions' => $totals->deductions_total,
                'Net pay' => $totals->net_total,
                'Employer cost' => $totals->employer_cost_total,
            ] as $label => $amount)
                <div class="rounded-lg bg-white p-4 shadow-sm dark:bg-gray-800">
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $label }}</p>
                    <p class="mt-1 text-xl font-semibold text-gray-900 dark:text-gray-100">₹ {{ number_format((float) $amount, 2) }}</p>
                </div>
            @endforeach
        </div>
        <div class="rounded-lg bg-white p-4 shadow-sm dark:bg-gray-800 sm:p-6">
            @if ($errors->any())
                <div class="mb-4 rounded-md bg-red-100 p-4 text-red-800 dark:bg-red-900 dark:text-red-100">
                    <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            @if (session('success'))<div class="mb-4 rounded-md bg-green-100 px-4 py-3 text-green-800 dark:bg-green-900 dark:text-green-100">{{ session('success') }}</div>@endif
            @if ($run->status === 'Draft')
                <p class="mb-4 text-sm text-gray-600 dark:text-gray-300">Update LOP days and manual TDS per employee, then review the payslips before finalizing. Finalization locks this run.</p>
            @endif
            <div class="overflow-x-auto">{{ $dataTable->table(['class' => 'table table-striped table-bordered']) }}</div>
        </div>
    </div></div>
    @push('scripts'){{ $dataTable->scripts() }}@endpush
</x-app-layout>
