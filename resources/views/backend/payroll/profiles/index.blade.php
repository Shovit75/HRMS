<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">Employee payroll profiles</h2>
            <a href="{{ route('payroll.profiles.create') }}" class="rounded-md bg-blue-600 px-4 py-2 text-center text-white hover:bg-blue-700">Add payroll profile</a>
        </div>
    </x-slot>
    <div class="py-2">
        <div class="mx-auto sm:px-6 lg:px-8">
            <div class="rounded-lg bg-white p-4 shadow-sm dark:bg-gray-800 sm:p-6">
                @if (session('success'))
                    <div class="mb-4 rounded-md bg-green-100 px-4 py-3 text-green-800 dark:bg-green-900 dark:text-green-100">{{ session('success') }}</div>
                @endif
                <p class="mb-4 text-sm text-gray-600 dark:text-gray-300">Salary profiles include encrypted PAN, UAN, and ESI identifiers. Check each employee's state and effective date before creating payroll.</p>
                <div class="overflow-x-auto">{{ $dataTable->table(['class' => 'table table-striped table-bordered']) }}</div>
            </div>
        </div>
    </div>
    @push('scripts'){{ $dataTable->scripts() }}@endpush
</x-app-layout>
