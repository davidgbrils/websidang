@props(['items' => []])

@if(count($items) > 0)
<nav class="flex" aria-label="Breadcrumb">
    <ol class="inline-flex items-center space-x-1 md:space-x-2 text-sm text-text-secondary">
        @foreach($items as $index => $item)
            <li class="inline-flex items-center">
                @if(!$loop->first)
                    <i data-lucide="chevron-right" class="w-4 h-4 mx-1 text-gray-400"></i>
                @endif
                
                @if(isset($item['url']) && !$loop->last)
                    <a href="{{ $item['url'] }}" class="inline-flex items-center hover:text-primary-blue hover:underline transition-colors">
                        {{ $item['label'] }}
                    </a>
                @else
                    <span class="text-primary-navy font-medium" aria-current="page">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
@endif
