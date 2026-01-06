<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Notifications Table') }}
        </h2>
    </x-slot>

    <div class="py-2">
        <div class="mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <!-- Filter Section with Add Users Button -->
                    <div class="mb-4 flex justify-between items-center gap-4">
                        <form id="filter-form" class="flex gap-3 flex-1 items-center">

                            <input type="text" name="search" class="flex-1 min-w-[150px] px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-gray-100" placeholder="Search">
                            
                            <select name="is_read" class="flex-1 min-w-[120px] px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-gray-100">
                                <option value="">All Status</option>
                                <option value="0">Unread</option>
                                <option value="1">Read</option>
                            </select>
                            
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 whitespace-nowrap">Filter</button>
                            <button type="button" id="reset-filter" class="px-4 py-2 bg-gray-800 dark:bg-gray-600 text-white rounded-md hover:bg-gray-700 whitespace-nowrap">Reset</button>
                        </form>
                        
                    </div>

                    <!-- DataTable -->
                    {{ $dataTable->table(['class' => 'table table-striped table-bordered']) }}

                </div>
            </div>
        </div>
    </div>

    @push('scripts')

        <script>
            $(function() {
                window.LaravelDataTables["notifications-table"].on('preXhr.dt', function(e, settings, data) {
                    data.search = $('input[name="search"]').val();
                    data.is_read = $('select[name="is_read"]').val();
                });
            });
        </script>

        {{ $dataTable->scripts() }}
        
        <script>
            $(document).ready(function() {
                $('#filter-form').on('submit', function(e) {
                    e.preventDefault();
                    window.LaravelDataTables['notifications-table'].ajax.reload();
                });

                $('#reset-filter').on('click', function() {
                    $('#filter-form')[0].reset();
                    window.LaravelDataTables['notifications-table'].ajax.reload();
                });
            });
        </script>

    @endpush
</x-app-layout>