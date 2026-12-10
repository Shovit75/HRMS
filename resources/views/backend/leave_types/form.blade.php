<form method="POST" action="{{ $leaveType ? route('leave-types.update', $leaveType) : route('leave-types.store') }}" class="max-w-2xl space-y-6">
    @csrf
    @if ($leaveType)
        @method('PUT')
    @endif

    <div>
        <label for="name" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Name <span class="text-red-500">*</span></label>
        <input id="name" name="name" type="text" value="{{ old('name', $leaveType?->name) }}" maxlength="255" required
               class="w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 @error('name') border-red-500 @enderror">
        @error('name')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="description" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Description</label>
        <textarea id="description" name="description" rows="4" maxlength="5000"
                  class="w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 @error('description') border-red-500 @enderror">{{ old('description', $leaveType?->description) }}</textarea>
        @error('description')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="annual_limit_days" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Annual limit (calendar days) <span class="text-red-500">*</span></label>
        <input id="annual_limit_days" name="annual_limit_days" type="number" min="1" max="366" value="{{ old('annual_limit_days', $leaveType?->annual_limit_days) }}" required
               class="w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 @error('annual_limit_days') border-red-500 @enderror">
        <p class="mt-1 text-xs text-gray-500">The maximum number of leave days available to each employee or HR user per calendar year.</p>
        @error('annual_limit_days')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="status" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Status <span class="text-red-500">*</span></label>
        <select id="status" name="status" required
                class="w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 @error('status') border-red-500 @enderror">
            <option value="Active" {{ old('status', $leaveType?->status ?? 'Active') === 'Active' ? 'selected' : '' }}>Active</option>
            <option value="Inactive" {{ old('status', $leaveType?->status) === 'Inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
        @error('status')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
    </div>

    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
        <a href="{{ route('leave-types.index') }}" class="w-full rounded-md bg-gray-600 px-6 py-2 text-center text-white hover:bg-gray-700 sm:w-auto">Cancel</a>
        <button type="submit" class="w-full rounded-md bg-blue-600 px-6 py-2 text-white hover:bg-blue-700 sm:w-auto">{{ $submitLabel }}</button>
    </div>
</form>
