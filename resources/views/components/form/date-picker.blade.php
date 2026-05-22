@props([
    'disabled' => false,
    'label' => null,
    'name' => '',
    'error' => null,
    'helper' => null,
])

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
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-text-secondary">
            <i data-lucide="calendar" class="h-4 w-4"></i>
        </div>
        <input 
            {{ $disabled ? 'disabled' : '' }} 
            type="date"
            name="{{ $name }}"
            id="{{ $name }}"
            {!! $attributes->merge(['class' => 'w-full pl-10 pr-4 py-2 border rounded-lg text-sm transition-colors focus:outline-none focus:ring-2 disabled:bg-gray-100 disabled:text-gray-500 ' . ($error ? 'border-danger focus:border-danger focus:ring-red-100' : 'border-border focus:border-primary-blue focus:ring-light-blue')]) !!}
        >
    </div>

    @if($error)
        <p class="mt-1 text-sm text-danger">{{ $error }}</p>
    @elseif($helper)
        <p class="mt-1 text-sm text-text-secondary">{{ $helper }}</p>
    @endif
</div>
