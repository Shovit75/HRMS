<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit User') }}
        </h2>
    </x-slot>

    <div class="py-2 mb-6">
        <div class="mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4 text-gray-900 dark:text-gray-100 sm:p-6">
                    
                    <form action="{{ route('users.update', $user->id) }}" method="POST" class="space-y-6">
                        @csrf

                        <!-- Row 1: Name and Email -->
                        <div class="flex flex-col gap-4 sm:flex-row sm:gap-6">
                            <!-- Name -->
                            <div class="flex-1">
                                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Name <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       name="name" 
                                       id="name" 
                                       value="{{ old('name', $user->name) }}"
                                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror" 
                                       placeholder="Enter full name"
                                       required>
                                @error('name')
                                    <p class="mt-1 text-sm text-red-500">* {{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="flex-1">
                                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Email <span class="text-red-500">*</span>
                                </label>
                                <input type="email" 
                                       name="email" 
                                       id="email" 
                                       value="{{ old('email', $user->email) }}"
                                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror" 
                                       placeholder="Enter email address"
                                       required>
                                @error('email')
                                    <p class="mt-1 text-sm text-red-500">* {{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Row 2: Phone and Role -->
                        <div class="flex flex-col gap-4 sm:flex-row sm:gap-6">
                            <!-- Phone -->
                            <div class="flex-1">
                                <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Phone <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       name="phone" 
                                       id="phone" 
                                       value="{{ old('phone', $user->phone) }}"
                                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('phone') border-red-500 @enderror" 
                                       placeholder="Enter phone number"
                                       required>
                                @error('phone')
                                    <p class="mt-1 text-sm text-red-500">* {{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Role -->
                            <div class="flex-1">
                                <label for="role" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Role <span class="text-red-500">*</span>
                                </label>
                                <select name="role" 
                                        id="role" 
                                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('role') border-red-500 @enderror"
                                        required>
                                    <option value="">Select Role</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->name }}" 
                                            {{ old('role', $user->roles->first()?->name) == $role->name ? 'selected' : '' }}>
                                            {{ ucwords(str_replace('-', ' ', $role->name)) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('role')
                                    <p class="mt-1 text-sm text-red-500">* {{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Row 3: Department and Designation -->
                        <div class="flex flex-col gap-4 sm:flex-row sm:gap-6" data-user-assignment-selectors>
                            <div class="flex-1">
                                <label for="department_id" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Department <span class="text-gray-500">(optional)</span>
                                </label>
                                <select name="department_id" id="department_id" data-department-select
                                        class="w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 @error('department_id') border-red-500 @enderror">
                                    <option value="">No department</option>
                                    @foreach($departments as $department)
                                        <option value="{{ $department->id }}"
                                            {{ (string) old('department_id', $user->department_id) === (string) $department->id ? 'selected' : '' }}>
                                            {{ $department->name }} ({{ $department->status }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('department_id')
                                    <p class="mt-1 text-sm text-red-500">* {{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex-1">
                                <label for="designation_id" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Designation <span class="text-gray-500">(optional)</span>
                                </label>
                                <select name="designation_id" id="designation_id" data-designation-select
                                        @disabled(!old('department_id', $user->department_id))
                                        class="w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 @error('designation_id') border-red-500 @enderror">
                                    <option value="">No designation</option>
                                    @foreach($designations as $designation)
                                        <option value="{{ $designation->id }}" data-department-id="{{ $designation->department_id }}"
                                            {{ (string) old('designation_id', $user->designation_id) === (string) $designation->id ? 'selected' : '' }}>
                                            {{ $designation->title }} — {{ $designation->department?->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('designation_id')
                                    <p class="mt-1 text-sm text-red-500">* {{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Row 4: Password and Confirm Password -->
                        <div class="flex flex-col gap-4 sm:flex-row sm:gap-6">
                            <!-- Password -->
                            <div class="flex-1">
                                <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Password <span class="text-gray-500">(Leave blank to keep current)</span>
                                </label>
                                <input type="password" 
                                       name="password" 
                                       id="password" 
                                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('password') border-red-500 @enderror" 
                                       placeholder="Enter new password">
                                @error('password')
                                    <p class="mt-1 text-sm text-red-500">* {{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Confirm Password -->
                            <div class="flex-1">
                                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Confirm Password
                                </label>
                                <input type="password" 
                                       name="password_confirmation" 
                                       id="password_confirmation" 
                                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                                       placeholder="Confirm new password">
                            </div>
                        </div>

                        <!-- Row 5: Status -->
                        <div class="flex flex-col gap-4 sm:flex-row sm:gap-6">
                            <!-- Status -->
                            <div class="flex-1">
                                <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Status <span class="text-red-500">*</span>
                                </label>
                                <select name="status" 
                                        id="status" 
                                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('status') border-red-500 @enderror"
                                        required>
                                    <option value="Active" {{ old('status', $user->status) == 'Active' ? 'selected' : '' }}>Active</option>
                                    <option value="Inactive" {{ old('status', $user->status) == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status')
                                    <p class="mt-1 text-sm text-red-500">* {{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        <!-- Buttons -->
                        <div class="flex flex-col-reverse items-stretch justify-end gap-3 pt-4 sm:flex-row sm:items-center sm:gap-4">
                            <a href="{{ route('users.index') }}" 
                               class="w-full px-6 py-2 text-center bg-gray-600 text-white rounded-md hover:bg-gray-700 transition sm:w-auto">
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="w-full px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition sm:w-auto">
                                Update User
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>