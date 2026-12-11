<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">Create monthly payroll run</h2></x-slot>
    <div class="py-2"><div class="mx-auto sm:px-6 lg:px-8"><div class="max-w-2xl rounded-lg bg-white p-4 shadow-sm dark:bg-gray-800 sm:p-6">
        @if ($errors->any())
            <div class="mb-5 rounded-md bg-red-100 p-4 text-red-800 dark:bg-red-900 dark:text-red-100">
                <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        <form method="POST" action="{{ route('payroll.runs.store') }}" class="space-y-5">
            @csrf
            <div>
                <label for="month" class="mb-2 block text-sm font-medium">Payroll month <span class="text-red-500">*</span></label>
                <select id="month" name="month" required class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100">
                    @foreach (range(1, 12) as $month)<option value="{{ $month }}" @selected((int) old('month', now()->month) === $month)>{{ \Carbon\Carbon::create(null, $month)->format('F') }}</option>@endforeach
                </select>
                @error('month')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="year" class="mb-2 block text-sm font-medium">Year <span class="text-red-500">*</span></label>
                <input id="year" name="year" type="number" min="2000" max="2100" required value="{{ old('year', now()->year) }}" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100">
                @error('year')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
            </div>
            <p class="text-sm text-gray-600 dark:text-gray-300">The run snapshots each active employee and HR salary profile and the state policy covering the full month. Dates before a profile's effective date are initially counted as LOP days; adjust LOP and TDS in the draft before finalizing.</p>
            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <a href="{{ route('payroll.runs.index') }}" class="rounded-md bg-gray-600 px-6 py-2 text-center text-white">Cancel</a>
                <button type="submit" class="rounded-md bg-blue-600 px-6 py-2 text-white">Create draft run</button>
            </div>
        </form>
    </div></div></div>
</x-app-layout>
