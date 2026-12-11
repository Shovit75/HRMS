<form method="POST" action="{{ $profile ? route('payroll.profiles.update', $profile) : route('payroll.profiles.store') }}" class="max-w-4xl space-y-6">
    @csrf
    @if ($profile) @method('PUT') @endif
    @unless ($profile)
        <div>
            <label for="user_id" class="mb-2 block text-sm font-medium">Employee or HR user <span class="text-red-500">*</span></label>
            <select id="user_id" name="user_id" required class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100">
                <option value="">Select an employee</option>
                @foreach ($employees as $employee)
                    <option value="{{ $employee->id }}" @selected((string) old('user_id') === (string) $employee->id)>{{ $employee->name }} ({{ $employee->email }})</option>
                @endforeach
            </select>
            @error('user_id')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
        </div>
    @else
        <div><span class="block text-sm font-medium">Employee</span><p class="mt-1 rounded-md border border-gray-200 px-3 py-2 dark:border-gray-600">{{ $profile->user->name }} ({{ $profile->user->email }})</p></div>
    @endunless

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="work_state" class="mb-2 block text-sm font-medium">Work state <span class="text-red-500">*</span></label>
            <select id="work_state" name="work_state" required class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100">
                @foreach ($states as $state)<option value="{{ $state }}" @selected(old('work_state', $profile?->work_state) === $state)>{{ $state }}</option>@endforeach
            </select>
            @error('work_state')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="effective_from" class="mb-2 block text-sm font-medium">Salary effective from <span class="text-red-500">*</span></label>
            <input id="effective_from" name="effective_from" type="text" data-flatpickr="date" autocomplete="off" required value="{{ old('effective_from', $profile?->effective_from?->format('Y-m-d')) }}" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100">
            @error('effective_from')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="pan" class="mb-2 block text-sm font-medium">PAN</label>
            <input id="pan" name="pan" maxlength="10" value="{{ old('pan') }}" autocomplete="off" class="w-full rounded-md border-gray-300 uppercase dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100" placeholder="{{ $profile?->pan ? 'Leave blank to keep saved PAN' : 'ABCDE1234F' }}">
            @error('pan')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
            @if ($profile?->pan)<p class="mt-1 text-xs text-gray-500">A PAN is saved. Leave blank to retain it.</p>@endif
        </div>
        <div>
            <label for="uan" class="mb-2 block text-sm font-medium">UAN</label>
            <input id="uan" name="uan" maxlength="12" value="{{ old('uan') }}" autocomplete="off" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100" placeholder="{{ $profile?->uan ? 'Leave blank to keep saved UAN' : '12 digit UAN' }}">
            @error('uan')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
            @if ($profile?->uan)<p class="mt-1 text-xs text-gray-500">A UAN is saved. Leave blank to retain it.</p>@endif
        </div>
        <div>
            <label for="esi_number" class="mb-2 block text-sm font-medium">ESI number</label>
            <input id="esi_number" name="esi_number" maxlength="30" value="{{ old('esi_number') }}" autocomplete="off" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100" placeholder="{{ $profile?->esi_number ? 'Leave blank to keep saved number' : 'ESI number' }}">
            @error('esi_number')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
            @if ($profile?->esi_number)<p class="mt-1 text-xs text-gray-500">An ESI number is saved. Leave blank to retain it.</p>@endif
        </div>
        <div class="flex flex-col justify-center gap-3">
            <label class="inline-flex items-center gap-2"><input type="checkbox" name="pf_applicable" value="1" @checked(old('pf_applicable', $profile?->pf_applicable ?? true)) class="rounded border-gray-300"> PF applicable</label>
            <label class="inline-flex items-center gap-2"><input type="checkbox" name="esi_applicable" value="1" @checked(old('esi_applicable', $profile?->esi_applicable)) class="rounded border-gray-300"> ESI applicable</label>
        </div>
    </div>

    <div>
        <h3 class="mb-3 text-lg font-semibold">Monthly salary components (INR)</h3>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ([
                'basic_salary' => 'Basic salary',
                'dearness_allowance' => 'Dearness allowance',
                'house_rent_allowance' => 'House rent allowance',
                'special_allowance' => 'Special allowance',
                'other_earnings' => 'Other earnings',
                'other_deductions' => 'Other deductions',
            ] as $field => $label)
                <div>
                    <label for="{{ $field }}" class="mb-2 block text-sm font-medium">{{ $label }} <span class="text-red-500">*</span></label>
                    <input id="{{ $field }}" name="{{ $field }}" type="number" step="0.01" min="0" max="9999999999.99" required value="{{ old($field, $profile?->$field ?? 0) }}" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100">
                    @error($field)<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
                </div>
            @endforeach
        </div>
        <p class="mt-3 text-xs text-gray-500">PF wages are calculated from Basic plus DA. ESI uses payable gross salary. Statutory rates and eligibility must be verified by your payroll administrator.</p>
    </div>

    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
        <a href="{{ route('payroll.profiles.index') }}" class="rounded-md bg-gray-600 px-6 py-2 text-center text-white hover:bg-gray-700">Cancel</a>
        <button type="submit" class="rounded-md bg-blue-600 px-6 py-2 text-white hover:bg-blue-700">{{ $profile ? 'Update profile' : 'Create profile' }}</button>
    </div>
</form>
