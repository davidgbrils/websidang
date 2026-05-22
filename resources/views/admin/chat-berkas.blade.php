@extends('layouts.app', ['role' => 'admin'])

@section('title', 'Chat Berkas')
@section('page_title', 'Chat Berkas')
@section('page_description', 'Komunikasi dengan mahasiswa terkait perbaikan berkas pendaftaran.')

@php
    $breadcrumbs = [
        ['label' => 'Admin', 'url' => '#'],
        ['label' => 'Chat Berkas']
    ];
@endphp

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 h-[600px]">
    <!-- Thread List -->
    <div class="bg-surface border border-border rounded-xl shadow-sm flex flex-col overflow-hidden">
        <div class="p-4 border-b border-border bg-gray-50/50">
            <div class="relative">
                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-text-secondary"></i>
                <input type="text" placeholder="Cari mahasiswa..." class="w-full pl-9 pr-4 py-2 border border-border rounded-lg text-sm focus:outline-none focus:border-primary-blue">
            </div>
        </div>
        <div class="flex-1 overflow-y-auto divide-y divide-border">
            <button class="w-full text-left p-4 hover:bg-gray-50 transition-colors bg-light-blue/10">
                <div class="flex justify-between items-start mb-1">
                    <span class="font-semibold text-primary-navy">Budi Santoso</span>
                    <span class="text-xs text-primary-blue font-medium">10:42</span>
                </div>
                <p class="text-sm text-text-secondary truncate">Baik pak, saya akan segera upload ulang.</p>
            </button>
            <button class="w-full text-left p-4 hover:bg-gray-50 transition-colors">
                <div class="flex justify-between items-start mb-1">
                    <span class="font-semibold text-primary-navy">Siti Aminah</span>
                    <span class="text-xs text-text-secondary">Kemarin</span>
                </div>
                <p class="text-sm text-text-secondary truncate">Terima kasih atas informasinya.</p>
            </button>
        </div>
    </div>

    <!-- Chat Area -->
    <div class="lg:col-span-2 bg-surface border border-border rounded-xl shadow-sm flex flex-col overflow-hidden">
        <div class="p-4 border-b border-border flex justify-between items-center bg-gray-50/50">
            <div>
                <h3 class="font-semibold text-primary-navy">Budi Santoso</h3>
                <p class="text-xs text-text-secondary">1234567890 - Sistem Informasi</p>
            </div>
            <button class="text-primary-blue hover:underline text-sm font-medium">Lihat Berkas</button>
        </div>
        
        <!-- Messages -->
        <div class="flex-1 overflow-y-auto p-4 space-y-4 bg-gray-50/30">
            <!-- Admin Message -->
            <div class="flex justify-end">
                <div class="bg-primary-blue text-white rounded-l-xl rounded-tr-xl p-3 max-w-[80%] shadow-sm">
                    <p class="text-sm">Mohon upload ulang bukti pembayaran karena file yang Anda lampirkan buram dan tidak terbaca.</p>
                    <span class="text-[10px] text-blue-200 mt-1 block text-right">10:30</span>
                </div>
            </div>
            
            <!-- Student Message -->
            <div class="flex justify-start">
                <div class="bg-white border border-border text-primary-navy rounded-r-xl rounded-tl-xl p-3 max-w-[80%] shadow-sm">
                    <p class="text-sm">Baik pak, saya akan segera upload ulang foto yang lebih jelas. Terima kasih.</p>
                    <span class="text-[10px] text-text-secondary mt-1 block">10:42</span>
                </div>
            </div>
        </div>

        <!-- Input -->
        <div class="p-4 border-t border-border bg-white">
            <div class="flex gap-2 mb-2">
                <span class="text-xs text-text-secondary bg-gray-100 px-2 py-1 rounded cursor-pointer hover:bg-gray-200">Template 1</span>
                <span class="text-xs text-text-secondary bg-gray-100 px-2 py-1 rounded cursor-pointer hover:bg-gray-200">Template 2</span>
            </div>
            <div class="flex gap-2">
                <input type="text" placeholder="Ketik pesan..." class="flex-1 border border-border rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-primary-blue">
                <button class="bg-primary-blue text-white w-10 h-10 rounded-lg flex items-center justify-center shrink-0 hover:bg-blue-700 transition-colors">
                    <i data-lucide="send" class="w-4 h-4"></i>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
