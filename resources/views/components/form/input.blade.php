@props([
    'disabled' => false,
    'label' => null,
    'name' => '',
    'error' => null,
    'helper' => null,
    'type' => 'text'
])

@php
    $errorKey = $name ? str_replace(['][', '[', ']'], ['.', '.', ''], $name) : null;
    $fieldError = $error ?? ($errorKey ? $errors->first($errorKey) : null);
@endphp

<div class="mb-4">
    @if($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-primary-navy mb-1">
            {{ $label }}
            @if(isset($attributes['required']))
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif
    
    <div class="relative">
        <input 
            {{ $disabled ? 'disabled' : '' }} 
            type="{{ $type }}"
            name="{{ $name }}"
            id="{{ $name }}"
            @if($name && ! $attributes->has('value') && ! in_array($type, ['password', 'file'], true))
                value="{{ old($name) }}"
            @endif
            aria-invalid="{{ $fieldError ? 'true' : 'false' }}"
            @if($fieldError) aria-describedby="{{ $name }}-error" @endif
            {!! $attributes->merge(['class' => 'w-full px-4 py-2 border rounded-lg text-sm transition-colors focus:outline-none focus:ring-2 disabled:bg-gray-100 disabled:text-gray-500 ' . ($fieldError ? 'border-danger focus:border-danger focus:ring-red-100' : 'border-border focus:border-primary-blue focus:ring-light-blue')]) !!}
        >
        @if($fieldError)
            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                <i data-lucide="alert-circle" class="h-5 w-5 text-danger"></i>
            </div>
        @endif
    </div>

    @if($fieldError)
        <p id="{{ $name }}-error" class="mt-1 text-sm text-danger">{{ $fieldError }}</p>
    @elseif($helper)
        <p class="mt-1 text-sm text-text-secondary">{{ $helper }}</p>
    @endif
</div>
