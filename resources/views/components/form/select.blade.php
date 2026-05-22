@props([
    'disabled' => false,
    'label' => null,
    'name' => '',
    'error' => null,
    'helper' => null,
    'options' => []
])

@php
    $errorKey = $name ? str_replace(['][', '[', ']'], ['.', '.', ''], $name) : null;
    $fieldError = $error ?? ($errorKey ? $errors->first($errorKey) : null);
    $selectedValue = old($name, $attributes->get('value'));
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
        <select 
            {{ $disabled ? 'disabled' : '' }} 
            name="{{ $name }}"
            id="{{ $name }}"
            aria-invalid="{{ $fieldError ? 'true' : 'false' }}"
            @if($fieldError) aria-describedby="{{ $name }}-error" @endif
            {!! $attributes->except('value')->merge(['class' => 'w-full px-4 py-2 border rounded-lg text-sm transition-colors focus:outline-none focus:ring-2 disabled:bg-gray-100 disabled:text-gray-500 appearance-none ' . ($fieldError ? 'border-danger focus:border-danger focus:ring-red-100' : 'border-border focus:border-primary-blue focus:ring-light-blue')]) !!}
        >
            <option value="" disabled @selected(blank($selectedValue))>Pilih {{ $label ?? 'Opsi' }}</option>
            @foreach($options as $value => $text)
                <option value="{{ $value }}" @selected((string) $selectedValue === (string) $value)>{{ $text }}</option>
            @endforeach
            {{ $slot }}
        </select>
        <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none text-text-secondary">
            <i data-lucide="chevron-down" class="w-4 h-4"></i>
        </div>
    </div>

    @if($fieldError)
        <p id="{{ $name }}-error" class="mt-1 text-sm text-danger">{{ $fieldError }}</p>
    @elseif($helper)
        <p class="mt-1 text-sm text-text-secondary">{{ $helper }}</p>
    @endif
</div>
