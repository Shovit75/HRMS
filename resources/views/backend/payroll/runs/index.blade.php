<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">Payroll runs</h2>
            <a href="{{ route('payroll.runs.create') }}" class="rounded-md bg-blue-600 px-4 py-2 text-center text-white hover:bg-blue-700">Create monthly run</a>
        </div>
    </x-slot>
    <div class="py-2"><div class="mx-auto sm:px-6 lg:px-8"><div class="rounded-lg bg-white p-4 shadow-sm dark:bg-gray-800 sm:p-6">
        @if (session('success'))<div class="mb-4 rounded-md bg-green-100 px-4 py-3 text-green-800 dark:bg-green-900 dark:text-green-100">{{ session('success') }}</div>@endif
        <div class="mb-4 rounded-md bg-yellow-50 px-4 py-3 text-sm text-yellow-900 dark:bg-yellow-900/30 dark:text-yellow-100">Payroll rules are employer-configured. Verify statutory rules before processing and finalizing each run.</div>
        <div class="overflow-x-auto">{{ $dataTable->table(['class' => 'table table-striped table-bordered']) }}</div>
    </div></div></div>
    @push('scripts'){{ $dataTable->scripts() }}@endpush
</x-app-layout>
