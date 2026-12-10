<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">Create Leave Type</h2>
    </x-slot>

    <div class="py-2">
        <div class="mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-lg bg-white shadow-sm dark:bg-gray-800">
                <div class="p-4 text-gray-900 dark:text-gray-100 sm:p-6">
                    @include('backend.leave_types.form', ['leaveType' => null, 'submitLabel' => 'Create Leave Type'])
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
