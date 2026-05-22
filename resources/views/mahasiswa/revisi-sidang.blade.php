@extends('layouts.app')

@section('title', 'Revisi Sidang')
@section('page_title', 'Revisi Sidang')
@section('page_description', 'Upload dokumen revisi final Anda sebelum batas waktu yang ditentukan.')

@php
    $breadcrumbs = [
        ['label' => 'Mahasiswa', 'url' => '#'],
        ['label' => 'Revisi Sidang']
    ];
    $upload = $sidang?->revisiMahasiswaUpload;
@endphp

@section('content')
@if(!$sidang || $sidang->status !== 'finalized')
    <x-empty-state icon="lock" title="Revisi Belum Dibuka" description="Menu revisi sidang aktif setelah admin melakukan finalisasi sidang." />
@else
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-surface border border-border rounded-xl shadow-sm p-6">
            <div class="flex justify-between items-start mb-6">
                <h3 class="text-lg font-semibold text-primary-navy">Upload Dokumen Revisi Final</h3>
                <x-status-badge :status="$upload?->status ?? 'pending'" />
            </div>

            <form action="{{ route('mahasiswa.revisi.upload', $sidang) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg flex gap-3">
                    <i data-lucide="info" class="w-5 h-5 text-primary-blue shrink-0"></i>
                    <div>
                        <p class="text-sm text-primary-navy font-medium mb-1">Template revisi</p>
                        <p class="text-xs text-text-secondary">Template DOCX/PDF advanced dapat digenerate admin. Untuk demo, upload revisi final PDF/DOCX di bawah.</p>
                    </div>
                </div>
                <x-form.input label="Dokumen Revisi Final" name="berkas" type="file" required />
                <div class="flex justify-end pt-4 border-t border-border">
                    <button type="submit" class="bg-primary-blue text-white px-6 py-2 rounded-lg font-medium hover:bg-blue-700 transition-colors">
                        Submit Revisi Final
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="lg:col-span-1 space-y-6">
        <div class="bg-surface border border-border rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-primary-navy mb-4">Informasi Deadline</h3>
            <div class="space-y-4">
                <div>
                    <p class="text-sm text-text-secondary">Batas Waktu Pengumpulan</p>
                    <p class="text-base font-medium text-danger mt-1">{{ $upload?->due_date?->format('d M Y') ?? $sidang->finalized_at?->addDays(7)->format('d M Y') }}</p>
                </div>
                <p class="text-xs text-text-secondary">Default tenggat revisi adalah 7 hari setelah sidang finalized.</p>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
