<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('View Notification') }}
        </h2>
    </x-slot>

    <div class="py-2 mb-6">
        <div class="mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <!-- Row 1: User and Type -->
                    <div class="flex flex-row gap-6 mb-4">
                        <!-- User -->
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                User
                            </label>
                            <div class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-gray-100">
                                {{ $notification->user ? $notification->user->name : 'N/A' }}
                            </div>
                        </div>

                        <!-- Type -->
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Type
                            </label>
                            <div class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-gray-100">
                                {{ $notification->type }}
                            </div>
                        </div>
                    </div>

                    <!-- Row 2: Title -->
                    <div class="flex flex-row gap-6 mb-4">
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Title
                            </label>
                            <div class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-gray-100">
                                {{ $notification->title }}
                            </div>
                        </div>
                    </div>

                    <!-- Row 3: Message -->
                    <div class="flex flex-row gap-6 mb-4">
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Message
                            </label>
                            <div class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-gray-100 min-h-[100px]">
                                {{ $notification->message }}
                            </div>
                        </div>
                    </div>

                    <!-- Row 4: Link and Status -->
                    <div class="flex flex-row gap-6 mb-4">

                        <!-- Status -->
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Status
                            </label>
                            <div class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-gray-100">
                                @if($notification->isReadByCurrentUser())
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                        Read
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                        Unread
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Created at -->
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Created At
                            </label>
                            <div class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-gray-100">
                                {{ $notification->created_at->format('d-m-Y H:i') }}
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex justify-end gap-3 mt-6">
                        @if(!$notification->isReadByCurrentUser())
                            <a href="{{ route('notifications.read', $notification->id) }}" 
                                class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-md transition">
                                Mark as Read
                            </a>
                        @endif

                        <a href="{{ route('notifications.index') }}" 
                           class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-md transition">
                            Back to List
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>