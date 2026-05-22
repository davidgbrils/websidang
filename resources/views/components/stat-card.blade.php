@props([
    'title',
    'value',
    'icon' => null,
    'color' => 'primary-blue',
    'trend' => null, // 'up' or 'down'
    'trendValue' => null
])

@php
    $colorClasses = [
        'primary-blue' => 'bg-light-blue text-primary-blue',
        'success' => 'bg-green-100 text-success',
        'warning' => 'bg-yellow-100 text-warning',
        'danger' => 'bg-red-100 text-danger',
        'info' => 'bg-blue-100 text-info',
        'analytics' => 'bg-purple-100 text-analytics',
    ];
    $iconBgClass = $colorClasses[$color] ?? $colorClasses['primary-blue'];
@endphp

<div class="bg-surface p-6 rounded-xl border border-border shadow-sm flex items-start gap-4 hover:shadow-md transition-shadow">
    @if($icon)
        <div class="w-12 h-12 rounded-lg flex items-center justify-center shrink-0 {{ $iconBgClass }}">
            <i data-lucide="{{ $icon }}" class="w-6 h-6"></i>
        </div>
    @endif
    <div class="flex-1 min-w-0">
        <p class="text-sm font-medium text-text-secondary truncate">{{ $title }}</p>
        <h3 class="text-2xl font-bold text-primary-navy mt-1">{{ $value }}</h3>
        
        @if($trend)
            <div class="flex items-center gap-1 mt-2 text-sm">
                @if($trend === 'up')
                    <i data-lucide="trending-up" class="w-4 h-4 text-success"></i>
                    <span class="text-success font-medium">{{ $trendValue }}</span>
                @else
                    <i data-lucide="trending-down" class="w-4 h-4 text-danger"></i>
                    <span class="text-danger font-medium">{{ $trendValue }}</span>
                @endif
                <span class="text-text-secondary ml-1">vs last month</span>
            </div>
        @endif
    </div>
</div>
