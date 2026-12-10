<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Users Table') }}
        </h2>
    </x-slot>

    <div class="py-2">
        <div class="mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4 text-gray-900 dark:text-gray-100 sm:p-6">
                    
                    <!-- Filter Section with Add Users Button -->
                    <div class="mb-4 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                        <form id="filter-form" class="flex min-w-0 flex-1 flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center">
                            <input type="text" name="name" class="w-full min-w-0 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-gray-100 sm:flex-1" placeholder="Search by name">
                            
                            <select name="status" class="w-full min-w-0 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-gray-100 sm:flex-1">
                                <option value="">All Status</option>
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                            
                            <select name="role" class="w-full min-w-0 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-gray-100 sm:flex-1">
                                <option value="">All Roles</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}">{{ $role->name }}</option>
                                @endforeach
                            </select>

                            <select name="department_id" class="w-full min-w-0 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-gray-100 sm:flex-1">
                                <option value="">All Departments</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}">{{ $department->name }}</option>
                                @endforeach
                            </select>

                            <select name="designation_id" class="w-full min-w-0 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-gray-100 sm:flex-1">
                                <option value="">All Designations</option>
                                @foreach($designations as $designation)
                                    <option value="{{ $designation->id }}">{{ $designation->title }} — {{ $designation->department?->name }}</option>
                                @endforeach
                            </select>
                            
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 whitespace-nowrap">Filter</button>
                            <button type="button" id="reset-filter" class="px-4 py-2 bg-gray-800 dark:bg-gray-600 text-white rounded-md hover:bg-gray-700 whitespace-nowrap">Reset</button>
                        </form>
                        
                        <a href="{{ route('users.create') }}"
                        class="inline-flex w-full items-center justify-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 whitespace-nowrap transition lg:w-auto">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                            Add User
                        </a>
                    </div>

                    <!-- DataTable -->
                    <div class="overflow-x-auto">
                        {{ $dataTable->table(['class' => 'table table-striped table-bordered']) }}
                    </div>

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
                    data.department_id = $('select[name="department_id"]').val();
                    data.designation_id = $('select[name="designation_id"]').val();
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