@extends('layouts.app')

@section('title', 'Berkas Persyaratan')
@section('page_title', 'Berkas Persyaratan')
@section('page_description', 'Kelola berkas-berkas persyaratan pendaftaran sidang Anda.')

@php
    $breadcrumbs = [
        ['label' => 'Mahasiswa', 'url' => '#'],
        ['label' => 'Berkas Persyaratan']
    ];
    $berkas = $pendaftaran?->berkas ?? collect();
    $needsAttention = $berkas->whereIn('status', ['pending', 'rejected']);
    $approved = $berkas->where('status', 'approved');
@endphp

@section('content')
<div class="space-y-6">
    @if($pendaftaran)
        <div class="bg-surface border border-border rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-primary-navy mb-4 border-b border-border pb-2">Upload Berkas</h3>
            <form action="{{ route('mahasiswa.berkas.upload', $pendaftaran) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                @csrf
                <x-form.select label="Jenis Berkas" name="jenis" required>
                    @foreach(['transkrip' => 'Transkrip Nilai', 'krs' => 'KRS Terakhir', 'draft_skripsi' => 'Draft Skripsi'] as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </x-form.select>
                <x-form.input label="File" name="berkas" type="file" required />
                <button type="submit" class="bg-primary-blue text-white px-6 py-2 rounded-lg font-medium hover:bg-blue-700 transition-colors mb-4">
                    Upload
                </button>
            </form>
        </div>
    @else
        <x-empty-state icon="file-plus" title="Belum Ada Pendaftaran" description="Buat pendaftaran sidang terlebih dahulu sebelum mengunggah berkas." />
    @endif
    
    <!-- Pending/Rejected Section -->
    <div class="bg-surface border border-border rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-semibold text-primary-navy mb-4 border-b border-border pb-2">Berkas Perlu Perhatian</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($needsAttention as $item)
            <div class="border {{ $item->status === 'rejected' ? 'border-red-200 bg-red-50/30' : 'border-yellow-200 bg-yellow-50/30' }} rounded-xl p-4">
                <div class="flex justify-between items-start mb-3">
                    <div class="flex items-center gap-2">
                        <i data-lucide="{{ $item->status === 'rejected' ? 'file-x' : 'file-clock' }}" class="w-5 h-5 {{ $item->status === 'rejected' ? 'text-danger' : 'text-warning' }}"></i>
                        <span class="font-medium text-primary-navy">{{ ucwords(str_replace('_', ' ', $item->jenis)) }}</span>
                    </div>
                    <x-status-badge :status="$item->status" />
                </div>
                <p class="text-sm text-text-secondary mb-4 line-clamp-2">{{ $item->catatan_admin ?: 'Menunggu verifikasi admin.' }}</p>
                <a href="{{ route('mahasiswa.berkas.download', $item) }}" class="text-sm text-primary-blue hover:underline font-medium">Lihat File</a>
            </div>
            @empty
                <p class="text-sm text-text-secondary">Tidak ada berkas pending/rejected.</p>
            @endforelse
        </div>
    </div>

    <!-- Approved Section -->
    <div class="bg-surface border border-border rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-semibold text-primary-navy mb-4 border-b border-border pb-2">Berkas Disetujui</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($approved as $item)
            <div class="border border-green-200 bg-green-50/30 rounded-xl p-4">
                <div class="flex justify-between items-start mb-3">
                    <div class="flex items-center gap-2">
                        <i data-lucide="file-check" class="w-5 h-5 text-success"></i>
                        <span class="font-medium text-primary-navy">{{ ucwords(str_replace('_', ' ', $item->jenis)) }}</span>
                    </div>
                    <x-status-badge status="approved" />
                </div>
                <p class="text-sm text-text-secondary mb-4">Telah diverifikasi.</p>
                <a href="{{ route('mahasiswa.berkas.download', $item) }}" class="text-sm text-primary-blue hover:underline font-medium">Lihat File</a>
            </div>
            @empty
                <p class="text-sm text-text-secondary">Belum ada berkas approved.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
