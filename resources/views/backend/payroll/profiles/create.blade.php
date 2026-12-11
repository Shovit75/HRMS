<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">Create employee payroll profile</h2></x-slot>
    <div class="py-2"><div class="mx-auto sm:px-6 lg:px-8"><div class="rounded-lg bg-white p-4 shadow-sm dark:bg-gray-800 sm:p-6">
        @if ($employees->isEmpty())
            <p class="text-gray-700 dark:text-gray-300">All active employees and HR users already have payroll profiles, or no eligible accounts exist.</p>
            <a href="{{ route('payroll.profiles.index') }}" class="mt-4 inline-block rounded-md bg-gray-600 px-4 py-2 text-white">Back</a>
        @else
            @include('backend.payroll.profiles.form', ['profile' => null, 'employees' => $employees, 'states' => $states])
        @endif
    </div></div></div>
</x-app-layout>
