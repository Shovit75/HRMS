@props([
    'name' => 'image',
    'label' => 'image',
    'required' => false,
    'currentImage' => null,
    'defaultImage' => asset('images/default.jpg'),
    'maxSize' => '1MB',
    'helpText' => null,
])

<div {{ $attributes->merge(['class' => 'flex-1']) }}>
    <label for="{{ $name }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
        {{ $label }} 
        @if($required)
            <span class="text-red-500">*</span>
        @endif
    </label>
    
    <!-- Image Preview -->
    <div class="mb-3">
        <img id="{{ $name }}-preview" 
            src="{{ $currentImage ?? $defaultImage }}" 
            alt="{{ $label }} Preview" 
            style="width: 180px; height: 180px; object-fit: stretch; border: 2px solid #D1D5DB;">
    </div>
    
    <!-- File Input -->
    <input type="file" 
           name="{{ $name }}" 
           id="{{ $name }}" 
           accept="image/*"
           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 @error($name) border-red-500 @enderror"
           {{ $required ? 'required' : '' }}>
    
    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
        {{ $helpText ?? "Allowed: JPG, PNG, JPEG (Max: {$maxSize})" }}
    </p>
    
    @error($name)
        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
    @enderror
</div>

@once
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Handle all image inputs with preview
            document.querySelectorAll('input[type="file"][accept*="image"]').forEach(input => {
                input.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    const previewId = this.id + '-preview';
                    const preview = document.getElementById(previewId);
                    
                    if (file && preview) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            preview.src = e.target.result;
                        }
                        reader.readAsDataURL(file);
                    }
                });
            });
        });
    </script>
    @endpush
@endonce