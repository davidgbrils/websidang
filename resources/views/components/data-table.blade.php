@props([
    'headers' => [],
    'hasSearch' => true,
    'hasFilter' => true,
    'hasPagination' => false
])

<div class="bg-surface border border-border rounded-xl shadow-sm overflow-hidden flex flex-col">
    <!-- Table Toolbar -->
    @if($hasSearch || $hasFilter || isset($actions))
        <div class="p-4 border-b border-border flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3 w-full sm:w-auto">
                @if($hasSearch)
                    <div class="relative w-full sm:w-64">
                        <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-text-secondary"></i>
                        <input type="text" placeholder="Search..." class="w-full pl-9 pr-4 py-2 border border-border rounded-lg text-sm focus:outline-none focus:border-primary-blue focus:ring-1 focus:ring-primary-blue transition-colors">
                    </div>
                @endif
                
                @if($hasFilter)
                    <button type="button" class="flex items-center gap-2 px-3 py-2 border border-border rounded-lg text-sm font-medium text-text-secondary hover:bg-gray-50 transition-colors">
                        <i data-lucide="filter" class="w-4 h-4"></i>
                        <span class="hidden sm:inline">Filter</span>
                    </button>
                @endif
            </div>

            @if(isset($actions))
                <div class="flex items-center gap-2">
                    {{ $actions }}
                </div>
            @endif
        </div>
    @endif

    <!-- Table Container -->
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-text-secondary">
            <thead class="text-xs uppercase bg-gray-50/50 border-b border-border text-primary-navy font-medium">
                <tr>
                    @foreach($headers as $header)
                        <th scope="col" class="px-6 py-3 whitespace-nowrap">{{ $header }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                {{ $slot }}
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($hasPagination)
        <div class="p-4 border-t border-border flex items-center justify-between text-sm">
            <span class="text-text-secondary">Menampilkan data pada halaman ini</span>
            <div class="flex items-center gap-1">
                <button type="button" class="p-1 rounded text-gray-400 hover:text-primary-navy hover:bg-gray-50 disabled:opacity-50"><i data-lucide="chevron-left" class="w-5 h-5"></i></button>
                <button type="button" class="px-3 py-1 rounded bg-light-blue text-primary-blue font-medium">1</button>
                <button type="button" class="px-3 py-1 rounded hover:bg-gray-50 text-text-secondary">2</button>
                <button type="button" class="px-3 py-1 rounded hover:bg-gray-50 text-text-secondary">3</button>
                <span class="px-2 text-text-secondary">...</span>
                <button type="button" class="px-3 py-1 rounded hover:bg-gray-50 text-text-secondary">10</button>
                <button type="button" class="p-1 rounded text-gray-400 hover:text-primary-navy hover:bg-gray-50"><i data-lucide="chevron-right" class="w-5 h-5"></i></button>
            </div>
        </div>
    @endif
</div>
