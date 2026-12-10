<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">{{ __('My Attendance') }}</h2>
    </x-slot>

    <div class="py-2">
        <div class="mx-auto space-y-4 sm:px-6 lg:px-8">
            <div class="rounded-lg bg-white p-4 shadow-sm dark:bg-gray-800 sm:p-6">
                @if (session('success'))
                    <div class="mb-4 rounded-md bg-green-100 px-4 py-3 text-green-800 dark:bg-green-900 dark:text-green-100" role="status">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="mb-4 rounded-md bg-red-100 px-4 py-3 text-red-800 dark:bg-red-900 dark:text-red-100" role="alert">{{ session('error') }}</div>
                @endif

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="font-semibold text-gray-900 dark:text-gray-100">Today, {{ now()->format('d-m-Y') }}</h3>
                        @if ($openAttendance)
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
                                Current session started {{ $openAttendance->date->format('d-m-Y') }} at {{ $openAttendance->check_in->format('H:i:s') }}.
                            </p>
                        @elseif ($todayAttendances->isNotEmpty())
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
                                {{ $todayAttendances->count() }} activities recorded today. You can check in again.
                            </p>
                        @else
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">You have not checked in today.</p>
                        @endif
                    </div>
                    <div class="flex flex-col gap-2 sm:flex-row">
                        @if (! $openAttendance)
                            <form method="POST" action="{{ route('attendances.check-in') }}">
                                @csrf
                                <button type="submit" class="w-full rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 sm:w-auto">Check In</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('attendances.check-out') }}">
                                @csrf
                                <button type="submit" class="w-full rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 sm:w-auto">Check Out</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>

            <div class="overflow-hidden rounded-lg bg-white shadow-sm dark:bg-gray-800">
                <div class="p-4 sm:p-6">
                    <h3 class="mb-4 font-semibold text-gray-900 dark:text-gray-100">Attendance History</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-gray-600 dark:text-gray-300">
                            <thead class="border-b text-xs uppercase text-gray-700 dark:text-gray-200">
                                <tr>
                                    <th class="px-3 py-3">Date</th>
                                    <th class="px-3 py-3">Check In</th>
                                    <th class="px-3 py-3">Check Out</th>
                                    <th class="px-3 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($attendances as $attendance)
                                    <tr class="border-b dark:border-gray-700">
                                        <td class="whitespace-nowrap px-3 py-3">{{ $attendance->date->format('d-m-Y') }}</td>
                                        <td class="whitespace-nowrap px-3 py-3">{{ $attendance->check_in?->format('H:i:s') ?? '—' }}</td>
                                        <td class="whitespace-nowrap px-3 py-3">{{ $attendance->check_out?->format('H:i:s') ?? '—' }}</td>
                                        @php
                                            $statusClasses = match ($attendance->status) {
                                                'Present' => 'bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100',
                                                'Late' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-800 dark:text-yellow-100',
                                                'Half Day' => 'bg-blue-100 text-blue-800 dark:bg-blue-800 dark:text-blue-100',
                                                'Absent' => 'bg-red-100 text-red-800 dark:bg-red-800 dark:text-red-100',
                                                default => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-100',
                                            };
                                        @endphp
                                        <td class="whitespace-nowrap px-3 py-3">
                                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium {{ $statusClasses }}">{{ $attendance->status }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="px-3 py-6 text-center">No attendance records yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">{{ $attendances->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
