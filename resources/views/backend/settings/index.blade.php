<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Configurations Table') }}
        </h2>
    </x-slot>

    <div class="py-2">
        <div class="mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4 text-gray-900 dark:text-gray-100 sm:p-6">
                    
                    <!-- Filter Section with Add Users Button -->
                    <div class="mb-4 flex justify-between items-center gap-4">

                        <!-- Read-only Config Table (Tailwind) -->
                        <div class="overflow-x-auto w-full rounded-lg border border-gray-200 dark:border-gray-700">
                            <table class="min-w-full w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300">
                                            Setting
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300">
                                            Value (Read-only)
                                        </th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800">
                                    <!-- App Name -->
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                        <td class="px-6 py-4 text-sm font-medium text-gray-800 dark:text-gray-200">
                                            App Name
                                        </td>
                                        <td class="px-6 py-4">
                                            <input
                                                type="text"
                                                value="{{ config('app.name') }}"
                                                disabled
                                                class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-900 px-3 py-2 text-sm text-gray-700 dark:text-gray-300 cursor-not-allowed"
                                            >
                                        </td>
                                    </tr>

                                    <!-- Timezone -->
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                        <td class="px-6 py-4 text-sm font-medium text-gray-800 dark:text-gray-200">
                                            Timezone
                                        </td>
                                        <td class="px-6 py-4">
                                            <input
                                                type="text"
                                                value="{{ config('app.timezone') }}"
                                                disabled
                                                class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-900 px-3 py-2 text-sm text-gray-700 dark:text-gray-300 cursor-not-allowed"
                                            >
                                        </td>
                                    </tr>

                                    <!-- Mail Host -->
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                        <td class="px-6 py-4 text-sm font-medium text-gray-800 dark:text-gray-200">
                                            Mail Host
                                        </td>
                                        <td class="px-6 py-4">
                                            <input
                                                type="text"
                                                value="{{ config('mail.mailers.smtp.host') }}"
                                                disabled
                                                class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-900 px-3 py-2 text-sm text-gray-700 dark:text-gray-300 cursor-not-allowed"
                                            >
                                        </td>
                                    </tr>

                                    <!-- Email Rate Limit -->
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                        <td class="px-6 py-4 text-sm font-medium text-gray-800 dark:text-gray-200">
                                            Email Rate Limit
                                        </td>
                                        <td class="px-6 py-4">
                                            <input
                                                type="number"
                                                value="{{ config('ratelimit.email_rate_limit') }}"
                                                disabled
                                                class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-900 px-3 py-2 text-sm text-gray-700 dark:text-gray-300 cursor-not-allowed"
                                            >
                                        </td>
                                    </tr>

                                    <!-- Email Rate Timeout -->
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                        <td class="px-6 py-4 text-sm font-medium text-gray-800 dark:text-gray-200">
                                            Email Rate Timeout (sec)
                                        </td>
                                        <td class="px-6 py-4">
                                            <input
                                                type="number"
                                                value="{{ config('ratelimit.email_rate_limit_timeout') }}"
                                                disabled
                                                class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-900 px-3 py-2 text-sm text-gray-700 dark:text-gray-300 cursor-not-allowed"
                                            >
                                        </td>
                                    </tr>

                                    <!-- IP Rate Limit -->
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                        <td class="px-6 py-4 text-sm font-medium text-gray-800 dark:text-gray-200">
                                            IP Rate Limit
                                        </td>
                                        <td class="px-6 py-4">
                                            <input
                                                type="number"
                                                value="{{ config('ratelimit.ip_rate_limit') }}"
                                                disabled
                                                class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-900 px-3 py-2 text-sm text-gray-700 dark:text-gray-300 cursor-not-allowed"
                                            >
                                        </td>
                                    </tr>

                                    <!-- IP Rate Timeout -->
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                        <td class="px-6 py-4 text-sm font-medium text-gray-800 dark:text-gray-200">
                                            IP Rate Timeout (sec)
                                        </td>
                                        <td class="px-6 py-4">
                                            <input
                                                type="number"
                                                value="{{ config('ratelimit.ip_rate_limit_timeout') }}"
                                                disabled
                                                class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-900 px-3 py-2 text-sm text-gray-700 dark:text-gray-300 cursor-not-allowed"
                                            >
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>

</x-app-layout>