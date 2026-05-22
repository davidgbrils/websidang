@extends('layouts.app', ['role' => 'admin'])

@section('title', 'Template Dokumen')
@section('page_title', 'Template Dokumen')
@section('page_description', 'Kelola template dokumen yang dapat diunduh oleh mahasiswa dan dosen.')

@php
    $breadcrumbs = [
        ['label' => 'Admin', 'url' => '#'],
        ['label' => 'Template Dokumen']
    ];
@endphp

@section('page_actions')
    <button class="flex items-center gap-2 bg-primary-blue text-white px-4 py-2 rounded-lg font-medium hover:bg-blue-700 transition-colors">
        <i data-lucide="upload" class="w-4 h-4"></i>
        <span>Upload Template Baru</span>
    </button>
@endsection

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <!-- Template Card -->
    <div class="bg-surface border border-border rounded-xl shadow-sm p-6 hover:shadow-md transition-shadow">
        <div class="flex justify-between items-start mb-4">
            <div class="w-12 h-12 bg-blue-50 text-primary-blue rounded-xl flex items-center justify-center">
                <i data-lucide="file-text" class="w-6 h-6"></i>
            </div>
            <div class="flex gap-2">
                <button class="text-text-secondary hover:text-primary-blue"><i data-lucide="edit" class="w-4 h-4"></i></button>
                <button class="text-text-secondary hover:text-danger"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
            </div>
        </div>
        <h3 class="font-semibold text-primary-navy mb-1">Template Lembar Persetujuan</h3>
        <p class="text-sm text-text-secondary mb-4 line-clamp-2">Template standar lembar persetujuan sidang untuk ditandatangani dosen pembimbing.</p>
        <div class="flex justify-between items-center text-sm">
            <span class="text-text-secondary">.DOCX • 145 KB</span>
            <span class="text-xs font-medium bg-gray-100 text-gray-600 px-2 py-1 rounded">Untuk Mahasiswa</span>
        </div>
    </div>

    <!-- Template Card -->
    <div class="bg-surface border border-border rounded-xl shadow-sm p-6 hover:shadow-md transition-shadow">
        <div class="flex justify-between items-start mb-4">
            <div class="w-12 h-12 bg-blue-50 text-primary-blue rounded-xl flex items-center justify-center">
                <i data-lucide="file-spreadsheet" class="w-6 h-6"></i>
            </div>
            <div class="flex gap-2">
                <button class="text-text-secondary hover:text-primary-blue"><i data-lucide="edit" class="w-4 h-4"></i></button>
                <button class="text-text-secondary hover:text-danger"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
            </div>
        </div>
        <h3 class="font-semibold text-primary-navy mb-1">Form Penilaian Manual</h3>
        <p class="text-sm text-text-secondary mb-4 line-clamp-2">Form penilaian alternatif jika dosen ingin mengisi secara offline terlebih dahulu.</p>
        <div class="flex justify-between items-center text-sm">
            <span class="text-text-secondary">.XLSX • 85 KB</span>
            <span class="text-xs font-medium bg-gray-100 text-gray-600 px-2 py-1 rounded">Untuk Dosen</span>
        </div>
    </div>
</div>
@endsection
