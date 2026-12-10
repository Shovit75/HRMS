<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">{{ __('Attendance') }}</h2>
            <a href="{{ route('attendances.create') }}" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 sm:w-auto">Create Attendance</a>
        </div>
    </x-slot>

    <div class="py-2">
        <div class="mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-lg bg-white shadow-sm dark:bg-gray-800">
                <div class="p-4 text-gray-900 dark:text-gray-100 sm:p-6">
                    @if (session('success'))
                        <div class="mb-4 rounded-md bg-green-100 px-4 py-3 text-green-800 dark:bg-green-900 dark:text-green-100" role="status">{{ session('success') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="mb-4 rounded-md bg-red-100 px-4 py-3 text-red-800 dark:bg-red-900 dark:text-red-100" role="alert">{{ session('error') }}</div>
                    @endif

                    @if ($canSelfAttend)
                        <div class="mb-6 rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h3 class="font-semibold text-gray-900 dark:text-gray-100">My Attendance · {{ now()->format('d-m-Y') }}</h3>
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
                            @if ($openAttendance)
                                <form method="POST" action="{{ route('attendances.check-out') }}">
                                    @csrf
                                    <button type="submit" class="w-full rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 sm:w-auto">Check Out</button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('attendances.check-in') }}">
                                    @csrf
                                    <button type="submit" class="w-full rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 sm:w-auto">Check In</button>
                                </form>
                            @endif
                        </div>
                        </div>
                    @endif

                    <form id="attendance-filter" class="mb-4 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-5">
                        <div>
                            <label for="attendance-name-filter" class="mb-1 block text-sm font-medium">Employee or HR name</label>
                            <input id="attendance-name-filter" name="name" type="search" placeholder="Search name" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100">
                        </div>
                        <div>
                            <label for="attendance-from-date" class="mb-1 block text-sm font-medium">From date and time</label>
                            <input id="attendance-from-date" name="from_date" type="text" data-flatpickr="datetime" autocomplete="off" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100">
                        </div>
                        <div>
                            <label for="attendance-to-date" class="mb-1 block text-sm font-medium">To date and time</label>
                            <input id="attendance-to-date" name="to_date" type="text" data-flatpickr="datetime" autocomplete="off" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100">
                        </div>
                        <div>
                            <label for="status-filter" class="mb-1 block text-sm font-medium">Status</label>
                            <select id="status-filter" name="status" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100">
                                <option value="">All statuses</option>
                                @foreach (['Present', 'Late', 'Half Day', 'Absent'] as $status)
                                    <option value="{{ $status }}">{{ $status }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex items-end gap-2">
                            <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Filter</button>
                            <button type="button" id="reset-attendance-filter" class="rounded-md bg-gray-700 px-4 py-2 text-white hover:bg-gray-800">Reset</button>
                        </div>
                    </form>

                    <div class="overflow-x-auto">
                        {{ $dataTable->table(['class' => 'table table-striped table-bordered']) }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        {{ $dataTable->scripts() }}
        <script>
            $(function () {
                const table = window.LaravelDataTables['attendances-table'];
                table.on('preXhr.dt', function (e, settings, data) {
                    data.status = $('#status-filter').val();
                    data.name = $('#attendance-name-filter').val();
                    data.from_date = $('#attendance-from-date').val();
                    data.to_date = $('#attendance-to-date').val();
                });
                $('#attendance-filter').on('submit', function (e) {
                    e.preventDefault();
                    table.ajax.reload();
                });
                $('#reset-attendance-filter').on('click', function () {
                    $('#attendance-filter')[0].reset();
                    $('#attendance-filter [data-flatpickr]').each(function () {
                        this._flatpickr?.clear();
                    });
                    table.ajax.reload();
                });
            });
        </script>
    @endpush
</x-app-layout>
