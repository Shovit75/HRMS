<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">Edit Leave Application</h2>
    </x-slot>

    <div class="py-2">
        <div class="mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-lg bg-white shadow-sm dark:bg-gray-800">
                <div class="p-4 text-gray-900 dark:text-gray-100 sm:p-6">
                    <form method="POST" action="{{ route('leaves.update', $leaveApplication) }}" class="max-w-2xl space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <span class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Employee</span>
                            <p class="rounded-md border border-gray-200 px-3 py-2 dark:border-gray-600">{{ $leaveApplication->user->name }} ({{ $leaveApplication->user->email }})</p>
                        </div>

                        <div>
                            <label for="leave_type_id" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Leave type <span class="text-red-500">*</span></label>
                            <select id="leave_type_id" name="leave_type_id" required
                                    class="w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 @error('leave_type_id') border-red-500 @enderror">
                                <option value="">Select a leave type</option>
                                @foreach ($leaveTypes as $leaveType)
                                    <option value="{{ $leaveType->id }}" {{ (string) old('leave_type_id', $leaveApplication->leave_type_id) === (string) $leaveType->id ? 'selected' : '' }}>{{ $leaveType->name }} (up to {{ $leaveType->annual_limit_days }} days/year){{ $leaveType->status === 'Inactive' ? ' (Inactive)' : '' }}</option>
                                @endforeach
                            </select>
                            @error('leave_type_id')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
                        </div>

                        <div class="grid gap-6 sm:grid-cols-2">
                            <div>
                                <label for="start_date" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Start date and time <span class="text-red-500">*</span></label>
                                <input id="start_date" name="start_date" type="text" data-flatpickr="datetime" autocomplete="off" value="{{ old('start_date', $leaveApplication->start_date->format('Y-m-d H:i')) }}" required
                                       class="w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 @error('start_date') border-red-500 @enderror">
                                @error('start_date')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="end_date" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">End date and time <span class="text-red-500">*</span></label>
                                <input id="end_date" name="end_date" type="text" data-flatpickr="datetime" autocomplete="off" value="{{ old('end_date', $leaveApplication->end_date->format('Y-m-d H:i')) }}" required
                                       class="w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 @error('end_date') border-red-500 @enderror">
                                @error('end_date')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div>
                            <label for="reason" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Reason <span class="text-red-500">*</span></label>
                            <textarea id="reason" name="reason" rows="5" maxlength="5000" required
                                      class="w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 @error('reason') border-red-500 @enderror">{{ old('reason', $leaveApplication->reason) }}</textarea>
                            @error('reason')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
                        </div>

                        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                            <a href="{{ route('leaves.index') }}" class="w-full rounded-md bg-gray-600 px-6 py-2 text-center text-white hover:bg-gray-700 sm:w-auto">Cancel</a>
                            <button type="submit" class="w-full rounded-md bg-blue-600 px-6 py-2 text-white hover:bg-blue-700 sm:w-auto">Update Application</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
