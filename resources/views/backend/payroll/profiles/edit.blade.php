<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">Edit payroll profile: {{ $profile->user->name }}</h2></x-slot>
    <div class="py-2"><div class="mx-auto sm:px-6 lg:px-8"><div class="rounded-lg bg-white p-4 shadow-sm dark:bg-gray-800 sm:p-6">
        @include('backend.payroll.profiles.form', ['profile' => $profile, 'employees' => collect(), 'states' => $states])
    </div></div></div>
</x-app-layout>
