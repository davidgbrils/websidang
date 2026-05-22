@props(['items' => []])

<div class="relative border-l-2 border-border ml-4 space-y-8">
    @foreach($items as $item)
        @php
            $type = $item['type'] ?? 'info';
            $colorClasses = [
                'success' => 'bg-green-100 border-green-500 text-success',
                'warning' => 'bg-yellow-100 border-yellow-500 text-warning',
                'danger' => 'bg-red-100 border-red-500 text-danger',
                'info' => 'bg-blue-100 border-blue-500 text-info',
                'primary' => 'bg-light-blue border-primary-blue text-primary-blue',
                'disabled' => 'bg-gray-100 border-gray-400 text-gray-500'
            ];
            
            $iconClasses = [
                'success' => 'text-success',
                'warning' => 'text-warning',
                'danger' => 'text-danger',
                'info' => 'text-info',
                'primary' => 'text-primary-blue',
                'disabled' => 'text-gray-500'
            ];
            
            $colorClass = $colorClasses[$type] ?? $colorClasses['info'];
            $iconClass = $iconClasses[$type] ?? $iconClasses['info'];
        @endphp
        
        <div class="relative pl-8">
            <!-- Timeline dot -->
            <div class="absolute -left-[9px] top-1 w-4 h-4 rounded-full border-2 bg-surface {{ $colorClass }}"></div>
            
            <!-- Content -->
            <div class="bg-surface border border-border rounded-xl p-4 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-2">
                    <h4 class="font-semibold text-primary-navy flex items-center gap-2">
                        @if(isset($item['icon']))
                            <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 {{ $iconClass }}"></i>
                        @endif
                        {{ $item['title'] }}
                    </h4>
                    <span class="text-xs font-medium text-text-secondary bg-gray-50 px-2 py-1 rounded-md">{{ $item['date'] }}</span>
                </div>
                <p class="text-sm text-text-secondary">{{ $item['description'] }}</p>
                
                @if(isset($item['content']))
                    <div class="mt-3 text-sm">
                        {{ $item['content'] }}
                    </div>
                @endif
            </div>
        </div>
    @endforeach
</div>
