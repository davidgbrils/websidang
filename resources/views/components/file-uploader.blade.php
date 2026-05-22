@props(['name', 'label' => 'Upload File', 'accept' => '.pdf,.doc,.docx', 'maxSize' => '5MB'])

@php
    $fieldError = $errors->first($name);
@endphp

<div x-data="{ isDragging: false, file: null, setFile(files) { this.file = files?.[0] ?? null; if (this.file) { this.$refs.fileInput.files = files; } } }" class="w-full">
    @if($label)
        <label class="block text-sm font-medium text-text-secondary mb-2">{{ $label }}</label>
    @endif
    
    <div 
        @dragover.prevent="isDragging = true"
        @dragleave.prevent="isDragging = false"
        @drop.prevent="isDragging = false; setFile($event.dataTransfer.files)"
        :class="isDragging ? 'border-primary-blue bg-light-blue/50' : '{{ $fieldError ? 'border-danger bg-red-50/40' : 'border-border hover:bg-gray-50' }}'"
        class="border-2 border-dashed rounded-xl p-8 text-center transition-colors cursor-pointer relative"
        @click="$refs.fileInput.click()"
    >
        <input 
            type="file" 
            name="{{ $name }}" 
            x-ref="fileInput" 
            class="hidden" 
            accept="{{ $accept }}"
            @change="setFile($event.target.files)"
            aria-invalid="{{ $fieldError ? 'true' : 'false' }}"
        >
        
        <div x-show="!file" class="space-y-2">
            <div class="w-12 h-12 bg-light-blue text-primary-blue rounded-full flex items-center justify-center mx-auto mb-3">
                <i data-lucide="upload-cloud" class="w-6 h-6"></i>
            </div>
            <p class="text-primary-navy font-medium">Klik untuk upload atau drag and drop</p>
            <p class="text-sm text-text-secondary">PDF, DOC, DOCX up to {{ $maxSize }}</p>
        </div>

        <div x-show="file" class="flex items-center justify-between bg-surface border border-border p-3 rounded-lg" style="display: none;">
            <div class="flex items-center gap-3 overflow-hidden">
                <i data-lucide="file-text" class="w-8 h-8 text-primary-blue shrink-0"></i>
                <div class="text-left min-w-0">
                    <p class="text-sm font-medium text-primary-navy truncate" x-text="file?.name"></p>
                    <p class="text-xs text-text-secondary" x-text="(file?.size / 1024 / 1024).toFixed(2) + ' MB'"></p>
                </div>
            </div>
            <button type="button" @click.stop="file = null; $refs.fileInput.value = null" class="p-2 text-danger hover:bg-red-50 rounded-lg transition-colors">
                <i data-lucide="trash-2" class="w-4 h-4"></i>
            </button>
        </div>
    </div>
    @if($fieldError)
        <p class="mt-1 text-sm text-danger">{{ $fieldError }}</p>
    @endif
</div>
