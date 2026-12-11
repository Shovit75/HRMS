<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">My payslips</h2></x-slot>
    <div class="py-2"><div class="mx-auto sm:px-6 lg:px-8"><div class="rounded-lg bg-white p-4 shadow-sm dark:bg-gray-800 sm:p-6">
        <p class="mb-4 text-sm text-gray-600 dark:text-gray-300">Only finalized payslips are listed here.</p>
        <div class="overflow-x-auto">{{ $dataTable->table(['class' => 'table table-striped table-bordered']) }}</div>
    </div></div></div>
    @push('scripts'){{ $dataTable->scripts() }}@endpush
</x-app-layout>
