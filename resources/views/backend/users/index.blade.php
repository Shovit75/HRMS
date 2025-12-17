<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Users Table') }}
        </h2>
    </x-slot>

    <div class="py-2">
        <div class="mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <!-- Filter Section with Add Users Button -->
                    <div class="mb-4 flex justify-between items-center gap-4">
                        <form id="filter-form" class="flex gap-3 flex-1 items-center">
                            <input type="text" name="name" class="flex-1 min-w-[150px] px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-gray-100" placeholder="Search by name">
                            
                            <select name="status" class="flex-1 min-w-[120px] px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-gray-100">
                                <option value="">All Status</option>
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                            
                            <select name="role" class="flex-1 min-w-[120px] px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-gray-100">
                                <option value="">All Roles</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                            
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 whitespace-nowrap">Filter</button>
                            <button type="button" id="reset-filter" class="px-4 py-2 bg-gray-800 dark:bg-gray-600 text-white rounded-md hover:bg-gray-700 whitespace-nowrap">Reset</button>
                        </form>
                        
                        <a href="{{ route('users.create') }}"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 whitespace-nowrap transition">                            
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                            Add User
                        </a>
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
                window.LaravelDataTables["users-table"].on('preXhr.dt', function(e, settings, data) {
                    data.name = $('input[name="name"]').val();
                    data.status = $('select[name="status"]').val();
                    data.role = $('select[name="role"]').val();
                });
            });
        </script>

        {{ $dataTable->scripts() }}
        
        <script>
            $(document).ready(function() {
                $('#filter-form').on('submit', function(e) {
                    e.preventDefault();
                    window.LaravelDataTables['users-table'].ajax.reload();
                });

                $('#reset-filter').on('click', function() {
                    $('#filter-form')[0].reset();
                    window.LaravelDataTables['users-table'].ajax.reload();
                });
            });
        </script>

    @endpush
</x-app-layout>