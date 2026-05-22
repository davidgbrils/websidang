@props(['title', 'time', 'isNew' => false, 'type' => 'info'])

@php
    $icon = 'info';
    $iconColor = 'text-info';
    $bgColor = 'bg-blue-100';

    if ($type === 'success') {
        $icon = 'check-circle';
        $iconColor = 'text-success';
        $bgColor = 'bg-green-100';
    } elseif ($type === 'warning') {
        $icon = 'alert-triangle';
        $iconColor = 'text-warning';
        $bgColor = 'bg-yellow-100';
    } elseif ($type === 'danger') {
        $icon = 'x-circle';
        $iconColor = 'text-danger';
        $bgColor = 'bg-red-100';
    }
@endphp

<div class="p-4 border-b border-border hover:bg-gray-50 transition-colors {{ $isNew ? 'bg-light-blue/20' : '' }}">
    <div class="flex gap-3">
        <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 {{ $bgColor }} {{ $iconColor }}">
            <i data-lucide="{{ $icon }}" class="w-5 h-5"></i>
        </div>
        <div class="flex-1 min-w-0">
            <div class="flex items-center justify-between gap-2 mb-1">
                <h4 class="text-sm font-semibold text-primary-navy truncate {{ $isNew ? '' : 'text-gray-700' }}">{{ $title }}</h4>
                <span class="text-xs text-text-secondary whitespace-nowrap">{{ $time }}</span>
            </div>
            <p class="text-sm text-text-secondary line-clamp-2">
                {{ $slot }}
            </p>
        </div>
        @if($isNew)
            <div class="shrink-0 mt-1.5">
                <div class="w-2 h-2 bg-primary-blue rounded-full"></div>
            </div>
        @endif
    </div>
</div>
