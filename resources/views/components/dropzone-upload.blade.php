@props([
    'name' => 'image',
    'label' => 'Image',
    'required' => false,
    'currentImage' => null,
    'defaultImage' => asset('images/default.jpg'),
    'maxSize' => '1MB',
    'helpText' => null,
])

@php
    $inputId = $name . '-upload';
@endphp

<div {{ $attributes->merge(['class' => 'flex-1']) }}
     data-dropzone-upload
     data-input-id="{{ $inputId }}"
     data-required="{{ $required ? 'true' : 'false' }}">
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
        {{ $label }}
        @if($required)
            <span class="text-red-500">*</span>
        @endif
    </label>

    <div class="mb-3" data-current-image>
        <img src="{{ $currentImage ?? $defaultImage }}"
             alt="{{ $label }} preview"
             class="h-36 w-36 rounded-md border-2 border-gray-300 object-cover dark:border-gray-600">
    </div>

    <div class="dropzone rounded-md border-2 border-dashed border-gray-300 dark:border-gray-600"
         data-dropzone
         tabindex="0"
         role="button"
         aria-label="Drop an image here or click to select one">
        <div class="dz-message text-sm text-gray-500 dark:text-gray-400">
            Drop an image here or click to select one
        </div>
    </div>

    <input type="file"
           name="{{ $name }}"
           id="{{ $inputId }}"
           accept="image/jpeg,image/png"
           hidden>

    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
        {{ $helpText ?? "Allowed: JPG, PNG (Max: {$maxSize})" }}
    </p>

    <p class="mt-1 text-sm text-red-500" data-required-error hidden>
        {{ $label }} is required.
    </p>

    @error($name)
        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
    @enderror
</div>
