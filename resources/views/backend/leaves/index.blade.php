<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">{{ $canManageAllLeaves ? 'Leave Applications' : 'My Leave Applications' }}</h2>
            <a href="{{ route('leaves.create') }}" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 sm:w-auto">Apply for Leave</a>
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

                    <form id="leave-filter" class="mb-4 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                        @if ($canManageAllLeaves)
                            <div>
                                <label for="leave-name-filter" class="mb-1 block text-sm font-medium">Employee or HR name</label>
                                <input id="leave-name-filter" name="name" type="search" placeholder="Search name" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100">
                            </div>
                        @endif
                        <div>
                            <label for="leave-from-date" class="mb-1 block text-sm font-medium">From date and time</label>
                            <input id="leave-from-date" name="from_date" type="text" data-flatpickr="datetime" autocomplete="off" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100">
                        </div>
                        <div>
                            <label for="leave-to-date" class="mb-1 block text-sm font-medium">To date and time</label>
                            <input id="leave-to-date" name="to_date" type="text" data-flatpickr="datetime" autocomplete="off" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100">
                        </div>
                        <div class="flex items-end gap-2">
                            <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Filter</button>
                            <button type="button" id="reset-leave-filter" class="rounded-md bg-gray-700 px-4 py-2 text-white hover:bg-gray-800">Reset</button>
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
                const table = window.LaravelDataTables['leave-applications-table'];
                table.on('preXhr.dt', function (e, settings, data) {
                    data.name = $('#leave-name-filter').val() || '';
                    data.from_date = $('#leave-from-date').val();
                    data.to_date = $('#leave-to-date').val();
                });
                $('#leave-filter').on('submit', function (e) {
                    e.preventDefault();
                    table.ajax.reload();
                });
                $('#reset-leave-filter').on('click', function () {
                    $('#leave-filter')[0].reset();
                    $('#leave-filter [data-flatpickr]').each(function () {
                        this._flatpickr?.clear();
                    });
                    table.ajax.reload();
                });
            });
        </script>
    @endpush
</x-app-layout>
