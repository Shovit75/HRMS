<!-- resources/views/components/sidebar.blade.php -->
<aside style="width: 15%; min-height: 93vh;" class="bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 flex-shrink-0 flex flex-col">

    <!-- Navigation -->
    <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">

        <!-- Section Divider -->
        <div class="py-2 pb-4">
            <p class="px-3 text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-widest">
                Admin Panel
            </p>
        </div>

        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}" 
           class="group relative flex items-center px-4 py-4 text-base font-medium rounded-xl transition-all duration-200
                  {{ request()->routeIs('dashboard') 
                     ? 'bg-white dark:bg-gray-800 text-gray-800 dark:text-white shadow-md' 
                     : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/50' }}">
            <svg class="w-6 h-6 flex-shrink-0" style="margin-right: 8px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            <span>Dashboard</span>
        </a>
        
        <!-- Profile -->
        <a href="{{ route('users.index') }}" 
           class="group relative flex items-center px-4 py-4 text-base font-medium rounded-xl transition-all duration-200
                  {{ request()->routeIs('users.index') 
                      ? 'bg-white dark:bg-gray-800 text-gray-800 dark:text-white shadow-md'
                      : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/50' }}">
            <svg class="w-6 h-6 flex-shrink-0" style="margin-right: 8px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            <span>Users</span>
        </a>

        @if(auth()->user()->hasRole('Admin'))

        <a href="{{ route('email-logs.index') }}" 
           class="group relative flex items-center px-4 py-4 text-base font-medium rounded-xl transition-all duration-200
                  {{ request()->routeIs('email-logs.index') 
                      ? 'bg-white dark:bg-gray-800 text-gray-800 dark:text-white shadow-md'
                      : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/50' }}">
            <svg class="w-6 h-6 flex-shrink-0" style="margin-right: 8px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
            </svg>
            <span>Email Logs</span>
        </a>

        @endif
        
        <a href="{{ route('notifications.index') }}" 
           class="group relative flex items-center px-4 py-4 text-base font-medium rounded-xl transition-all duration-200
                  {{ request()->routeIs('notifications.index') 
                      ? 'bg-white dark:bg-gray-800 text-gray-800 dark:text-white shadow-md'
                      : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/50' }}">
            <svg class="w-6 h-6 flex-shrink-0" style="margin-right: 8px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 2a6 6 0 00-6 6c0 4.314-1.5 6.5-2 7h16c-.5-.5-2-2.686-2-7a6 6 0 00-6-6z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.5 17a1.5 1.5 0 003 0h-3z"/>
            </svg></svg>
            <span>Notifications</span>
        </a>

        <!-- Section Divider -->
        <div class="pt-8 pb-4">
            <p class="px-3 text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-widest">
                Configurations
            </p>
        </div>
        
        <!-- Settings -->
        <a href="{{ route('settings.index') }}" 
           class="group flex items-center px-4 py-4 text-base font-medium rounded-xl transition-all duration-200
                  text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/50">
            <svg class="w-6 h-6 flex-shrink-0" style="margin-right: 8px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
            <span>Configurations</span>
        </a>
    </nav>
</aside>