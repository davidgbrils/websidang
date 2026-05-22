@props(['id', 'title', 'position' => 'right'])

@php
    $positionClass = $position === 'right' ? 'right-0' : 'left-0';
    $translateStart = $position === 'right' ? 'translate-x-full' : '-translate-x-full';
@endphp

<div 
    x-data="{ show: false }"
    x-show="show"
    x-on:open-drawer.window="$event.detail === '{{ $id }}' ? show = true : null"
    x-on:close-drawer.window="$event.detail === '{{ $id }}' ? show = false : null"
    x-on:keydown.escape.window="show = false"
    style="display: none;"
    class="fixed inset-0 z-50 overflow-hidden"
>
    <!-- Backdrop -->
    <div 
        x-show="show"
        x-transition:enter="ease-in-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in-out duration-300"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="absolute inset-0 bg-gray-900/50 transition-opacity"
        @click="show = false"
    ></div>

    <!-- Drawer Panel -->
    <div class="fixed inset-y-0 {{ $positionClass }} flex max-w-full">
        <div 
            x-show="show"
            x-transition:enter="transform transition ease-in-out duration-300"
            x-transition:enter-start="{{ $translateStart }}"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transform transition ease-in-out duration-300"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="{{ $translateStart }}"
            class="w-screen max-w-md"
            @click.stop
        >
            <div class="h-full flex flex-col bg-surface shadow-xl">
                <!-- Header -->
                <div class="px-6 py-4 border-b border-border bg-gray-50/50 flex justify-between items-center">
                    <h2 class="text-lg font-semibold text-primary-navy">{{ $title }}</h2>
                    <button @click="show = false" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
                
                <!-- Body -->
                <div class="flex-1 relative overflow-y-auto px-6 py-4">
                    {{ $slot }}
                </div>
                
                <!-- Footer -->
                @if(isset($footer))
                    <div class="px-6 py-4 border-t border-border bg-gray-50/50 flex justify-end gap-3">
                        {{ $footer }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
