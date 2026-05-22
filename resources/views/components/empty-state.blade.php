@props(['icon' => 'inbox', 'title' => 'Tidak ada data', 'description' => 'Belum ada data yang dapat ditampilkan.', 'action' => null])

<div class="flex flex-col items-center justify-center p-8 text-center bg-surface border border-border rounded-xl border-dashed">
    <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-4 text-gray-400">
        <i data-lucide="{{ $icon }}" class="w-8 h-8"></i>
    </div>
    <h3 class="text-lg font-medium text-primary-navy mb-1">{{ $title }}</h3>
    <p class="text-sm text-text-secondary max-w-sm mb-6">{{ $description }}</p>
    
    @if($action)
        {{ $action }}
    @endif
</div>
