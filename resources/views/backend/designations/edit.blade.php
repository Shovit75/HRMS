<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
            {{ __('Edit Designation') }}
        </h2>
    </x-slot>

    <div class="py-2">
        <div class="mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-lg bg-white shadow-sm dark:bg-gray-800">
                <div class="p-4 text-gray-900 dark:text-gray-100 sm:p-6">
                    <form method="POST" action="{{ route('designations.update', $designation) }}" class="max-w-2xl space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="title" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Job title <span class="text-red-500">*</span>
                            </label>
                            <input id="title" name="title" type="text" value="{{ old('title', $designation->title) }}" maxlength="255" required
                                   class="w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 @error('title') border-red-500 @enderror">
                            @error('title')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="department_id" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Department <span class="text-red-500">*</span>
                            </label>
                            <select id="department_id" name="department_id" required
                                    class="w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 @error('department_id') border-red-500 @enderror">
                                <option value="">Select department</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}"
                                        {{ (string) old('department_id', $designation->department_id) === (string) $department->id ? 'selected' : '' }}>
                                        {{ $department->name }} ({{ $department->status }})
                                    </option>
                                @endforeach
                            </select>
                            @error('department_id')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                            <a href="{{ route('designations.index') }}"
                               class="w-full rounded-md bg-gray-600 px-6 py-2 text-center text-white hover:bg-gray-700 sm:w-auto">
                                Cancel
                            </a>
                            <button type="submit"
                                    class="w-full rounded-md bg-blue-600 px-6 py-2 text-white hover:bg-blue-700 sm:w-auto">
                                Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
