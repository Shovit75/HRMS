<div>
    <!-- Simplicity is the ultimate sophistication. - Leonardo da Vinci -->
    <x-dropdown align="right" width="48">
        <x-slot name="trigger">
            <button
                class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">
                <div class="relative">
                    <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 2a6 6 0 00-6 6c0 4.314-1.5 6.5-2 7h16c-.5-.5-2-2.686-2-7a6 6 0 00-6-6z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8.5 17a1.5 1.5 0 003 0h-3z" />
                    </svg>
                    @if($unreadCount > 0)
                        <span
                            class="absolute -top-1 -right-1 inline-flex items-center justify-center px-1 text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full">
                            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                        </span>
                    @endif
                </div>
            </button>
        </x-slot>

        <x-slot name="content">
            @forelse ($unread_notifications as $notification)
                <x-dropdown-link :href="route('notifications.view', ['id' => $notification->id])">
                    {{ __($notification->message) }}
                </x-dropdown-link>
            @empty
                <x-dropdown-link href="#">
                    {{ __('No unread notifications') }}
                </x-dropdown-link>
            @endforelse

            <x-dropdown-link :href="route('notifications.index')">
                {{ __('See All Notifications') }}
            </x-dropdown-link>
        </x-slot>
    </x-dropdown>
</div>