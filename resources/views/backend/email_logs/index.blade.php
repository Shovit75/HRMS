<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Email Logs Table') }}
        </h2>
    </x-slot>

    <div class="py-2">
        <div class="mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4 text-gray-900 dark:text-gray-100 sm:p-6">
                    
                    <!-- Filter Section -->
                    <div class="mb-4">
                        <form id="filter-form">
                            <div class="flex flex-wrap gap-3 mb-3">
                                <input type="text" name="message_id" class="w-full sm:w-auto sm:flex-1 sm:min-w-[180px] px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-gray-100" placeholder="Search by message id">

                                <input type="text" name="subject" class="w-full sm:w-auto sm:flex-1 sm:min-w-[180px] px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-gray-100" placeholder="Search by subject">

                                <input type="text" name="recipent_email" class="w-full sm:w-auto sm:flex-1 sm:min-w-[180px] px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-gray-100" placeholder="Search by email">

                                <input type="text" name="sending_domain" class="w-full sm:w-auto sm:flex-1 sm:min-w-[180px] px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-gray-100" placeholder="Search by domain">
                            </div>

                            <div class="flex flex-wrap gap-3">

                                <select name="status" class="w-full px-5 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-gray-100 sm:w-auto sm:flex-1 sm:min-w-[180px]">
                                    <option value="">All Status</option>
                                    <option value="pending">Pending</option>
                                    <option value="delivery">Delivered</option>
                                    <option value="bounce">Bounced</option>
                                    <option value="soft bounce">Soft Bounced</option>
                                    <option value="unsubscribe">Unsubscribed</option>
                                    <option value="spam complaint">Spam Complaint</option>
                                    <option value="reject">Rejected</option>
                                </select>

                                <div class="w-full flex items-center gap-2 sm:w-auto sm:flex-1 sm:min-w-[180px]">
                                    <span class="text-sm font-medium whitespace-nowrap">From:</span>
                                    <input type="text" name="from_date" data-flatpickr="date" autocomplete="off" class="min-w-0 flex-1 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-gray-100">
                                </div>

                                <div class="w-full flex items-center gap-2 sm:w-auto sm:flex-1 sm:min-w-[180px]">
                                    <span class="text-sm font-medium whitespace-nowrap">To:</span>
                                    <input type="text" name="to_date" data-flatpickr="date" autocomplete="off" class="min-w-0 flex-1 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-gray-100">
                                </div>
                                
                                <button type="submit" class="w-full px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 sm:w-auto">Filter</button>
                                <button type="button" id="reset-filter" class="w-full px-6 py-2 bg-gray-800 dark:bg-gray-600 text-white rounded-md hover:bg-gray-700 sm:w-auto">Reset</button>
                            </div>
                        </form>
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
                window.LaravelDataTables["email-logs-table"].on('preXhr.dt', function(e, settings, data) {
                    data.message_id = $('input[name="message_id"]').val();
                    data.subject = $('input[name="subject"]').val();
                    data.sending_domain = $('input[name="sending_domain"]').val();
                    data.recipent_email = $('input[name="recipent_email"]').val();
                    data.status = $('select[name="status"]').val();
                    data.from_date = $('input[name="from_date"]').val();
                    data.to_date = $('input[name="to_date"]').val();
                });
            });
        </script>

        {{ $dataTable->scripts() }}
        
        <script>
            $(document).ready(function() {
                $('#filter-form').on('submit', function(e) {
                    e.preventDefault();
                    window.LaravelDataTables['email-logs-table'].ajax.reload();
                });

                $('#reset-filter').on('click', function() {
                    $('#filter-form')[0].reset();
                    window.LaravelDataTables['email-logs-table'].ajax.reload();
                });
            });
        </script>

    @endpush
</x-app-layout>