@php
    $slabs = old('professional_tax_slabs', $policy?->professionalTaxSlabs?->map(fn ($slab) => [
        'minimum_monthly_gross' => $slab->minimum_monthly_gross,
        'maximum_monthly_gross' => $slab->maximum_monthly_gross,
        'monthly_amount' => $slab->monthly_amount,
    ])->all() ?? []);
    $months = [1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April', 5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August', 9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'];
    $selectedMonths = old('lwf_months', $policy?->lwf_months ?? []);
@endphp
<form method="POST" action="{{ $policy ? route('payroll.policies.update', $policy) : route('payroll.policies.store') }}" class="max-w-5xl space-y-8">
    @csrf
    @if ($policy) @method('PUT') @endif
    @if ($errors->any())
        <div class="rounded-md bg-red-100 p-4 text-red-800 dark:bg-red-900 dark:text-red-100">
            <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="state" class="mb-2 block text-sm font-medium">State / UT <span class="text-red-500">*</span></label>
            <select id="state" name="state" required @disabled($policy) class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100">
                @foreach ($states as $state)<option value="{{ $state }}" @selected(old('state', $policy?->state) === $state)>{{ $state }}</option>@endforeach
            </select>
            @if ($policy)<input type="hidden" name="state" value="{{ $policy->state }}">@endif
            @error('state')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label for="effective_from" class="mb-2 block text-sm font-medium">Effective from <span class="text-red-500">*</span></label>
                <input id="effective_from" name="effective_from" type="text" data-flatpickr="date" autocomplete="off" required value="{{ old('effective_from', $policy?->effective_from?->format('Y-m-d')) }}" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100">
                @error('effective_from')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="effective_to" class="mb-2 block text-sm font-medium">Effective to</label>
                <input id="effective_to" name="effective_to" type="text" data-flatpickr="date" autocomplete="off" value="{{ old('effective_to', $policy?->effective_to?->format('Y-m-d')) }}" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100">
                @error('effective_to')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <section>
        <h3 class="mb-3 text-lg font-semibold">Provident fund and ESI</h3>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ([
                'pf_employee_rate' => 'Employee PF rate (%)',
                'pf_employer_rate' => 'Employer PF rate (%)',
                'pf_wage_ceiling' => 'PF wage ceiling (optional)',
                'esi_employee_rate' => 'Employee ESI rate (%)',
                'esi_employer_rate' => 'Employer ESI rate (%)',
                'esi_salary_ceiling' => 'ESI salary ceiling (optional)',
            ] as $field => $label)
                <div>
                    <label for="{{ $field }}" class="mb-2 block text-sm font-medium">{{ $label }}</label>
                    <input id="{{ $field }}" name="{{ $field }}" type="number" step="0.001" min="0" max="{{ str_contains($field, 'rate') ? 100 : 9999999999.99 }}" value="{{ old($field, $policy?->$field ?? 0) }}" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100">
                    @error($field)<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
                </div>
            @endforeach
        </div>
    </section>

    <section>
        <h3 class="mb-3 text-lg font-semibold">Professional tax slabs</h3>
        <p class="mb-3 text-sm text-gray-600 dark:text-gray-300">Gross-salary ranges are inclusive. Leave a maximum blank only for the final open-ended range.</p>
        <div id="pt-slabs" class="space-y-3">
            @foreach ($slabs as $index => $slab)
                <div class="pt-slab grid gap-3 rounded-md border border-gray-200 p-3 sm:grid-cols-4 dark:border-gray-700">
                    <label class="text-sm">Minimum gross
                        <input type="number" name="professional_tax_slabs[{{ $index }}][minimum_monthly_gross]" min="0" step="0.01" value="{{ $slab['minimum_monthly_gross'] ?? '' }}" class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700">
                    </label>
                    <label class="text-sm">Maximum gross
                        <input type="number" name="professional_tax_slabs[{{ $index }}][maximum_monthly_gross]" min="0" step="0.01" value="{{ $slab['maximum_monthly_gross'] ?? '' }}" class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700">
                    </label>
                    <label class="text-sm">Monthly PT amount
                        <input type="number" name="professional_tax_slabs[{{ $index }}][monthly_amount]" min="0" step="0.01" value="{{ $slab['monthly_amount'] ?? '' }}" class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700">
                    </label>
                    <button type="button" class="remove-pt-slab self-end rounded-md bg-red-600 px-3 py-2 text-sm text-white">Remove slab</button>
                </div>
            @endforeach
        </div>
        @error('professional_tax_slabs')<p class="mt-2 text-sm text-red-500">{{ $message }}</p>@enderror
        <button id="add-pt-slab" type="button" class="mt-3 rounded-md bg-gray-700 px-3 py-2 text-sm text-white">Add slab</button>
    </section>

    <section>
        <h3 class="mb-3 text-lg font-semibold">Labour Welfare Fund (LWF)</h3>
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="lwf_employee_amount" class="mb-2 block text-sm font-medium">Employee contribution amount per applicable month</label>
                <input id="lwf_employee_amount" name="lwf_employee_amount" type="number" min="0" step="0.01" value="{{ old('lwf_employee_amount', $policy?->lwf_employee_amount ?? 0) }}" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700">
                @error('lwf_employee_amount')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="lwf_employer_amount" class="mb-2 block text-sm font-medium">Employer contribution amount per applicable month</label>
                <input id="lwf_employer_amount" name="lwf_employer_amount" type="number" min="0" step="0.01" value="{{ old('lwf_employer_amount', $policy?->lwf_employer_amount ?? 0) }}" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700">
                @error('lwf_employer_amount')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="mt-4">
            <span class="mb-2 block text-sm font-medium">LWF applicable payroll months</span>
            <div class="grid grid-cols-2 gap-2 sm:grid-cols-4 lg:grid-cols-6">
                @foreach ($months as $number => $month)
                    <label class="inline-flex items-center gap-2 text-sm"><input type="checkbox" name="lwf_months[]" value="{{ $number }}" @checked(in_array($number, array_map('intval', $selectedMonths), true)) class="rounded border-gray-300"> {{ $month }}</label>
                @endforeach
            </div>
        </div>
    </section>

    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
        <a href="{{ route('payroll.policies.index') }}" class="rounded-md bg-gray-600 px-6 py-2 text-center text-white">Cancel</a>
        <button type="submit" class="rounded-md bg-blue-600 px-6 py-2 text-white">{{ $policy ? 'Update policy' : 'Create policy' }}</button>
    </div>
</form>
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.getElementById('pt-slabs');
        let nextIndex = container.querySelectorAll('.pt-slab').length;
        document.getElementById('add-pt-slab').addEventListener('click', function () {
            const row = document.createElement('div');
            row.className = 'pt-slab grid gap-3 rounded-md border border-gray-200 p-3 sm:grid-cols-4 dark:border-gray-700';
            row.innerHTML = `
                <label class="text-sm">Minimum gross<input type="number" name="professional_tax_slabs[${nextIndex}][minimum_monthly_gross]" min="0" step="0.01" class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700"></label>
                <label class="text-sm">Maximum gross<input type="number" name="professional_tax_slabs[${nextIndex}][maximum_monthly_gross]" min="0" step="0.01" class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700"></label>
                <label class="text-sm">Monthly PT amount<input type="number" name="professional_tax_slabs[${nextIndex}][monthly_amount]" min="0" step="0.01" class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700"></label>
                <button type="button" class="remove-pt-slab self-end rounded-md bg-red-600 px-3 py-2 text-sm text-white">Remove slab</button>`;
            container.appendChild(row);
            nextIndex++;
        });
        container.addEventListener('click', function (event) {
            if (event.target.closest('.remove-pt-slab')) event.target.closest('.pt-slab').remove();
        });
    });
</script>
@endpush
