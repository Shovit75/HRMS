<form method="POST" action="{{ $attendance ? route('attendances.update', $attendance) : route('attendances.store') }}" class="max-w-2xl space-y-6">
    @csrf
    @if ($attendance)
        @method('PUT')
        <div>
            <span class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Employee</span>
            <p class="rounded-md border border-gray-200 px-3 py-2 dark:border-gray-600">{{ $attendance->user->name }} ({{ $attendance->user->email }})</p>
        </div>
    @else
        <div>
            <label for="user_id" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Employee or HR user <span class="text-red-500">*</span></label>
            <select id="user_id" name="user_id" required class="w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 @error('user_id') border-red-500 @enderror">
                <option value="">Select an employee or HR user</option>
                @foreach ($employees as $employee)
                    <option value="{{ $employee->id }}" {{ (string) old('user_id') === (string) $employee->id ? 'selected' : '' }}>
                        {{ $employee->name }} ({{ $employee->email }})
                    </option>
                @endforeach
            </select>
            @error('user_id')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
            @if ($employees->isEmpty())
                <p class="mt-1 text-sm text-gray-500">There are no employee or HR accounts available.</p>
            @endif
        </div>
    @endif

    <div class="grid gap-6 sm:grid-cols-2">
        <div>
            <label for="date" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Attendance date <span class="text-red-500">*</span></label>
            <input id="date" name="date" type="text" data-flatpickr="date" autocomplete="off" value="{{ old('date', $attendance?->date->format('Y-m-d') ?? now()->toDateString()) }}" required class="w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 @error('date') border-red-500 @enderror">
            @error('date')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="status" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Status <span class="text-red-500">*</span></label>
            <select id="status" name="status" required class="w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 @error('status') border-red-500 @enderror">
                @foreach (['Present', 'Late', 'Half Day', 'Absent'] as $status)
                    <option value="{{ $status }}" {{ old('status', $attendance?->status ?? 'Present') === $status ? 'selected' : '' }}>{{ $status }}</option>
                @endforeach
            </select>
            @error('status')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="check_in" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Check-in time</label>
            <input id="check_in" name="check_in" type="text" data-flatpickr="datetime" autocomplete="off" value="{{ old('check_in', $attendance?->check_in?->format('Y-m-d H:i')) }}" class="w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 @error('check_in') border-red-500 @enderror">
            <p class="mt-1 text-xs text-gray-500">Required unless status is Absent.</p>
            @error('check_in')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="check_out" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Check-out time</label>
            <input id="check_out" name="check_out" type="text" data-flatpickr="datetime" autocomplete="off" value="{{ old('check_out', $attendance?->check_out?->format('Y-m-d H:i')) }}" class="w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 @error('check_out') border-red-500 @enderror">
            <p class="mt-1 text-xs text-gray-500">Optional; must be after check-in.</p>
            @error('check_out')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
        <a href="{{ route('attendances.index') }}" class="w-full rounded-md bg-gray-600 px-6 py-2 text-center text-white hover:bg-gray-700 sm:w-auto">Cancel</a>
        <button type="submit" class="w-full rounded-md bg-blue-600 px-6 py-2 text-white hover:bg-blue-700 sm:w-auto">{{ $attendance ? 'Update Attendance' : 'Create Attendance' }}</button>
    </div>
</form>
