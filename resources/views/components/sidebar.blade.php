<!-- resources/views/components/sidebar.blade.php -->
<aside class="hrms-sidebar w-full shrink-0 border-b border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800 lg:sticky lg:top-16 lg:h-[calc(100vh-4rem)] lg:w-64 lg:overflow-y-auto lg:border-b-0 lg:border-r">

    <!-- Navigation -->
    <nav class="flex items-center gap-1 overflow-x-auto px-3 py-2 lg:flex-col lg:items-stretch lg:gap-1.5 lg:overflow-x-visible lg:px-4 lg:py-5">

        <!-- Section Divider -->
        <div class="hidden py-2 pb-4 lg:block">
            <p class="px-3 text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-widest">
                Admin Panel
            </p>
        </div>

        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}" 
           class="group relative flex min-w-max items-center rounded-xl px-3 py-3 text-sm font-medium transition-all duration-200 lg:px-4 lg:py-4 lg:text-base
                  {{ request()->routeIs('dashboard') 
                     ? 'bg-white dark:bg-gray-800 text-gray-800 dark:text-white shadow-md' 
                     : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/50' }}">
            <svg class="mr-2 h-5 w-5 shrink-0 lg:h-6 lg:w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            <span>Dashboard</span>
        </a>
        
        <!-- Roles -->
        @if(auth()->user()->hasAnyRole(['Admin', 'HR']))
            <a href="{{ route('roles.index') }}"
               class="group relative flex min-w-max items-center rounded-xl px-3 py-3 text-sm font-medium transition-all duration-200 lg:px-4 lg:py-4 lg:text-base
                      {{ request()->routeIs('roles.*')
                          ? 'bg-white dark:bg-gray-800 text-gray-800 dark:text-white shadow-md'
                          : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/50' }}">
                <svg class="mr-2 h-5 w-5 shrink-0 lg:h-6 lg:w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                <span>Roles</span>
            </a>
        @endif

        <!-- Users -->
        <a href="{{ route('users.index') }}" 
           class="group relative flex min-w-max items-center rounded-xl px-3 py-3 text-sm font-medium transition-all duration-200 lg:px-4 lg:py-4 lg:text-base
                  {{ request()->routeIs('users.index') 
                      ? 'bg-white dark:bg-gray-800 text-gray-800 dark:text-white shadow-md'
                      : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/50' }}">
                <svg class="mr-2 h-5 w-5 shrink-0 lg:h-6 lg:w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
            <span>Users</span>
        </a>

        <a href="{{ route('departments.index') }}"
            class="group relative flex min-w-max items-center rounded-xl px-3 py-3 text-sm font-medium transition-all duration-200 lg:px-4 lg:py-4 lg:text-base
                  {{ request()->routeIs('departments.*')
                      ? 'bg-white dark:bg-gray-800 text-gray-800 dark:text-white shadow-md'
                      : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/50' }}">
            <svg class="mr-2 h-5 w-5 shrink-0 lg:h-6 lg:w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21h18M5 21V7l8-4v18m6 0V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01"></path>
            </svg>
            <span>Departments</span>
        </a>

        <a href="{{ route('designations.index') }}"
            class="group relative flex min-w-max items-center rounded-xl px-3 py-3 text-sm font-medium transition-all duration-200 lg:px-4 lg:py-4 lg:text-base
                    {{ request()->routeIs('designations.*')
                      ? 'bg-white dark:bg-gray-800 text-gray-800 dark:text-white shadow-md'
                      : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/50' }}">
            <svg class="mr-2 h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 13v-1a8 8 0 0116 0v1"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 13h2v5H4a1 1 0 01-1-1v-3a1 1 0 011-1z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13h-2v5h2a1 1 0 001-1v-3a1 1 0 00-1-1z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 18v1a2 2 0 01-2 2h-4"/>
            </svg>
            <span>Designations</span>
        </a>

        <a href="{{ route('attendances.index') }}"
            class="group relative flex min-w-max items-center rounded-xl px-3 py-3 text-sm font-medium transition-all duration-200 lg:px-4 lg:py-4 lg:text-base
                    {{ request()->routeIs('attendances.*')
                      ? 'bg-white dark:bg-gray-800 text-gray-800 dark:text-white shadow-md'
                      : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/50' }}">
            <svg class="mr-2 h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
            </svg>
            <span>Attendance</span>
        </a>


        <a href="{{ route('leave-types.index') }}"
            class="group relative flex min-w-max items-center rounded-xl px-3 py-3 text-sm font-medium transition-all duration-200 lg:px-4 lg:py-4 lg:text-base
                    {{ request()->routeIs('leave-types.*')
                      ? 'bg-white dark:bg-gray-800 text-gray-800 dark:text-white shadow-md'
                      : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/50' }}">
            <svg class="mr-2 h-6 w-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 7h6m-6 4h6"></path>
            </svg>
            <span>Leave Types</span>
        </a>

        @if(auth()->user()->hasAnyRole(['Admin', 'HR']))

        <a href="{{ route('leaves.index') }}"
            class="group relative flex min-w-max items-center rounded-xl px-3 py-3 text-sm font-medium transition-all duration-200 lg:px-4 lg:py-4 lg:text-base
                    {{ request()->routeIs('leaves.*')
                      ? 'bg-white dark:bg-gray-800 text-gray-800 dark:text-white shadow-md'
                      : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/50' }}">
            <svg class="mr-2 h-6 w-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13H4V6a1 1 0 011-1zM8 15h3m-3 3h7"></path>
            </svg>
            <span>Leave Applications</span>
        </a>

        @endif

        <a href="{{ route('payroll.payslips.index') }}"
            class="group relative flex min-w-max items-center rounded-xl px-3 py-3 text-sm font-medium transition-all duration-200 lg:px-4 lg:py-4 lg:text-base
                    {{ request()->routeIs('payroll.payslips.*')
                      ? 'bg-white dark:bg-gray-800 text-gray-800 dark:text-white shadow-md'
                      : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/50' }}">
            <svg class="mr-2 h-6 w-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 3h7l5 5v13H7a2 2 0 01-2-2V5a2 2 0 012-2zM14 3v5h5M9 13h6m-6 4h6"></path>
            </svg>
            <span>My Payslips</span>
        </a>

        @if(auth()->user()->hasAnyRole(['Admin', 'HR']))

        <a href="{{ route('payroll.runs.index') }}"
            class="group relative flex min-w-max items-center rounded-xl px-3 py-3 text-sm font-medium transition-all duration-200 lg:px-4 lg:py-4 lg:text-base
                    {{ request()->routeIs('payroll.runs.*')
                      ? 'bg-white dark:bg-gray-800 text-gray-800 dark:text-white shadow-md'
                      : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/50' }}">
            <svg class="mr-2 h-6 w-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5h16M4 10h16M4 15h10m-10 4h10M18 15v4m-2-2h4"></path>
            </svg>
            <span>Payroll Runs</span>
        </a>

        <a href="{{ route('payroll.profiles.index') }}"
            class="group relative flex min-w-max items-center rounded-xl px-3 py-3 text-sm font-medium transition-all duration-200 lg:px-4 lg:py-4 lg:text-base
                    {{ request()->routeIs('payroll.profiles.*')
                      ? 'bg-white dark:bg-gray-800 text-gray-800 dark:text-white shadow-md'
                      : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/50' }}">
            <svg class="mr-2 h-6 w-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m6-10a4 4 0 100-8 4 4 0 000 8zm7-1v6m-3-3h6"></path>
            </svg>
            <span>Employee Payroll</span>
        </a>

        <a href="{{ route('payroll.policies.index') }}"
            class="group relative flex min-w-max items-center rounded-xl px-3 py-3 text-sm font-medium transition-all duration-200 lg:px-4 lg:py-4 lg:text-base
                    {{ request()->routeIs('payroll.policies.*')
                      ? 'bg-white dark:bg-gray-800 text-gray-800 dark:text-white shadow-md'
                      : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/50' }}">
            <svg class="mr-2 h-6 w-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3l8 4v5c0 5-3.4 8-8 9-4.6-1-8-4-8-9V7l8-4zm-3 9l2 2 4-4"></path>
            </svg>
            <span>Payroll Policies</span>
        </a>

        <a href="{{ route('email-logs.index') }}" 
           class="group relative flex min-w-max items-center rounded-xl px-3 py-3 text-sm font-medium transition-all duration-200 lg:px-4 lg:py-4 lg:text-base
                  {{ request()->routeIs('email-logs.index') 
                      ? 'bg-white dark:bg-gray-800 text-gray-800 dark:text-white shadow-md'
                      : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/50' }}">
            <svg class="mr-2 h-5 w-5 shrink-0 lg:h-6 lg:w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
            </svg>
            <span>Email Logs</span>
        </a>

        @endif

        <!-- Section Divider -->
        <div class="hidden pt-8 pb-4 lg:block">
            <p class="px-3 text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-widest">
                Configurations
            </p>
        </div>

        <!-- Settings -->
        <a href="{{ route('settings.index') }}" 
           class="group flex min-w-max items-center rounded-xl px-3 py-3 text-sm font-medium transition-all duration-200 lg:px-4 lg:py-4 lg:text-base
                  text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/50">
            <svg class="mr-2 h-5 w-5 shrink-0 lg:h-6 lg:w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
            <span>Configurations</span>
        </a>
    </nav>
</aside>