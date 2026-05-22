@extends('layouts.app', ['role' => 'staff'])

@section('title', 'Persiapan Ruangan & Dokumen')
@section('page_title', 'Persiapan Sidang')
@section('page_description', 'Checklist persiapan ruangan dan dokumen fisik untuk sidang.')

@php
    $breadcrumbs = [
        ['label' => 'Staff', 'url' => '#'],
        ['label' => 'Persiapan Ruangan']
    ];
@endphp

@section('content')
<div class="bg-surface border border-border rounded-xl shadow-sm overflow-hidden">
    <div class="p-4 border-b border-border bg-gray-50/50 flex flex-wrap justify-between items-center gap-4">
        <div class="flex gap-2 w-full sm:w-auto">
            <x-form.select name="filter_status" class="min-w-[150px]">
                <option value="all">Semua Status</option>
                <option value="pending" selected>Belum Siap</option>
                <option value="done">Selesai</option>
            </x-form.select>
        </div>
        <div class="relative w-full sm:w-64">
            <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-text-secondary"></i>
            <input type="text" placeholder="Cari ruangan..." class="w-full pl-9 pr-4 py-2 border border-border rounded-lg text-sm focus:outline-none focus:border-primary-blue">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-6">
        <!-- Ruang 101 -->
        <div class="border border-border rounded-xl p-4 shadow-sm relative overflow-hidden">
            <div class="absolute top-0 right-0 w-2 h-full bg-success"></div>
            <div class="flex justify-between items-start mb-4 border-b border-border pb-3">
                <div>
                    <h3 class="text-lg font-bold text-primary-navy flex items-center gap-2">
                        <i data-lucide="map-pin" class="w-5 h-5 text-primary-blue"></i> Ruang 101
                    </h3>
                    <p class="text-sm text-text-secondary mt-1">Sesi 1: 09:00 - 11:00 (Budi Santoso)</p>
                </div>
                <x-status-badge status="ready" text="Siap" />
            </div>
            
            <div class="space-y-3">
                <label class="flex items-start gap-3 p-2 bg-gray-50 rounded-lg opacity-70">
                    <input type="checkbox" checked disabled class="mt-1 rounded text-primary-blue">
                    <span class="text-sm font-medium text-text-secondary line-through">Proyektor / Layar</span>
                </label>
                <label class="flex items-start gap-3 p-2 bg-gray-50 rounded-lg opacity-70">
                    <input type="checkbox" checked disabled class="mt-1 rounded text-primary-blue">
                    <span class="text-sm font-medium text-text-secondary line-through">Kabel HDMI/VGA</span>
                </label>
                <label class="flex items-start gap-3 p-2 bg-gray-50 rounded-lg opacity-70">
                    <input type="checkbox" checked disabled class="mt-1 rounded text-primary-blue">
                    <span class="text-sm font-medium text-text-secondary line-through">Print Form Penilaian (3 Rangkap)</span>
                </label>
                <label class="flex items-start gap-3 p-2 bg-gray-50 rounded-lg opacity-70">
                    <input type="checkbox" checked disabled class="mt-1 rounded text-primary-blue">
                    <span class="text-sm font-medium text-text-secondary line-through">Print Berita Acara (1 Rangkap)</span>
                </label>
            </div>
        </div>

        <!-- Ruang 102 -->
        <div class="border border-primary-blue rounded-xl p-4 shadow-sm relative overflow-hidden bg-light-blue/10">
            <div class="absolute top-0 right-0 w-2 h-full bg-warning"></div>
            <div class="flex justify-between items-start mb-4 border-b border-border pb-3">
                <div>
                    <h3 class="text-lg font-bold text-primary-navy flex items-center gap-2">
                        <i data-lucide="map-pin" class="w-5 h-5 text-primary-blue"></i> Ruang 102
                    </h3>
                    <p class="text-sm text-text-secondary mt-1">Sesi 2: 13:00 - 15:00 (Siti Aminah)</p>
                </div>
                <x-status-badge status="pending" text="Perlu Persiapan" />
            </div>
            
            <div class="space-y-3">
                <label class="flex items-start gap-3 p-2 hover:bg-white rounded-lg cursor-pointer transition-colors border border-transparent hover:border-border">
                    <input type="checkbox" class="mt-1 rounded border-gray-300 text-primary-blue shadow-sm focus:ring-primary-blue">
                    <span class="text-sm font-medium text-primary-navy">Proyektor / Layar</span>
                </label>
                <label class="flex items-start gap-3 p-2 hover:bg-white rounded-lg cursor-pointer transition-colors border border-transparent hover:border-border">
                    <input type="checkbox" class="mt-1 rounded border-gray-300 text-primary-blue shadow-sm focus:ring-primary-blue">
                    <span class="text-sm font-medium text-primary-navy">Kabel HDMI/VGA</span>
                </label>
                <label class="flex items-start gap-3 p-2 bg-white rounded-lg cursor-pointer border border-border shadow-sm">
                    <input type="checkbox" class="mt-1 rounded border-gray-300 text-primary-blue shadow-sm focus:ring-primary-blue">
                    <div class="flex-1">
                        <span class="text-sm font-medium text-primary-navy">Print Form Penilaian (3 Rangkap)</span>
                        <div class="mt-2 flex gap-2">
                            <button class="text-xs bg-gray-100 px-2 py-1 rounded border border-border flex items-center gap-1 hover:bg-gray-200"><i data-lucide="printer" class="w-3 h-3"></i> Print Sekarang</button>
                        </div>
                    </div>
                </label>
                <label class="flex items-start gap-3 p-2 bg-white rounded-lg cursor-pointer border border-border shadow-sm">
                    <input type="checkbox" class="mt-1 rounded border-gray-300 text-primary-blue shadow-sm focus:ring-primary-blue">
                    <div class="flex-1">
                        <span class="text-sm font-medium text-primary-navy">Print Berita Acara (1 Rangkap)</span>
                        <div class="mt-2 flex gap-2">
                            <button class="text-xs bg-gray-100 px-2 py-1 rounded border border-border flex items-center gap-1 hover:bg-gray-200"><i data-lucide="printer" class="w-3 h-3"></i> Print Sekarang</button>
                        </div>
                    </div>
                </label>
            </div>
            
            <div class="mt-4 pt-4 border-t border-border flex justify-end">
                <button class="bg-primary-blue text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                    Simpan Progress
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
