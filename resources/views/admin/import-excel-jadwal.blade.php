@extends('layouts.app', ['role' => 'admin'])

@section('title', 'Import Jadwal')
@section('page_title', 'Import Jadwal Sidang')
@section('page_description', 'Upload file Excel untuk membuat jadwal sidang secara massal.')

@php
    $breadcrumbs = [
        ['label' => 'Admin', 'url' => '#'],
        ['label' => 'Penjadwalan Sidang', 'url' => '/admin/penjadwalan-sidang'],
        ['label' => 'Import Excel']
    ];
@endphp

@section('content')
<div class="bg-surface border border-border rounded-xl shadow-sm p-6 max-w-3xl">
    <x-stepper :steps="[
        ['label' => 'Upload File'],
        ['label' => 'Mapping Kolom'],
        ['label' => 'Validasi Data'],
        ['label' => 'Selesai']
    ]" currentStep="1" />

    <div class="mt-12 space-y-6">
        <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg flex gap-3">
            <i data-lucide="info" class="w-5 h-5 text-primary-blue shrink-0"></i>
            <div>
                <p class="text-sm text-primary-navy font-medium mb-1">Gunakan Template Standar</p>
                <p class="text-xs text-text-secondary mb-3">Untuk hasil terbaik, gunakan template Excel yang telah kami sediakan.</p>
                <button type="button" class="text-sm bg-white border border-border px-3 py-1.5 rounded text-primary-navy hover:bg-gray-50 flex items-center gap-2">
                    <i data-lucide="download" class="w-4 h-4"></i>
                    Download Template Jadwal.xlsx
                </button>
            </div>
        </div>

        <form action="{{ route('admin.import-excel-jadwal.preview') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            <x-file-uploader name="file" label="Upload File Jadwal" accept=".csv,.txt,.xlsx,.xls" maxSize="10MB" />
            <input type="hidden" name="mapping[tanggal]" value="0">
            <input type="hidden" name="mapping[jam_mulai]" value="1">
            <input type="hidden" name="mapping[mahasiswa]" value="2">
            <input type="hidden" name="mapping[penguji_1]" value="3">
            <input type="hidden" name="mapping[penguji_2]" value="4">
            <input type="hidden" name="mapping[pembimbing]" value="5">

            @if(session('import_preview'))
                @php($preview = session('import_preview'))
                <div class="rounded-lg border {{ empty($preview['errors']) ? 'border-green-200 bg-green-50' : 'border-yellow-200 bg-yellow-50' }} p-4 text-sm">
                    <p class="font-medium text-primary-navy">Preview import selesai: {{ max(count($preview['rows'] ?? []) - 1, 0) }} baris terbaca.</p>
                    @if(! empty($preview['errors']))
                        <ul class="mt-2 list-disc pl-5 text-warning space-y-1">
                            @foreach(array_slice($preview['errors'], 0, 5) as $error)
                                <li>Baris {{ $error['row'] }}: {{ $error['field'] }} - {{ $error['message'] }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endif

            <div class="flex justify-end pt-4 border-t border-border mt-8">
                <button type="submit" class="bg-primary-blue text-white px-6 py-2 rounded-lg font-medium hover:bg-blue-700 transition-colors">
                    Upload & Preview
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
