@extends('layouts.app', ['role' => 'dosen_penguji'])

@section('title', 'Review Revisi Mahasiswa')
@section('page_title', 'Review Revisi')
@section('page_description', 'Verifikasi dokumen revisi final dari mahasiswa.')

@php
    $breadcrumbs = [
        ['label' => 'Dosen Penguji', 'url' => '#'],
        ['label' => 'Review Revisi']
    ];
@endphp

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-1 space-y-6">
        <!-- List Mahasiswa -->
        <div class="bg-surface border border-border rounded-xl shadow-sm overflow-hidden flex flex-col h-[500px]">
            <div class="p-4 border-b border-border bg-gray-50/50">
                <h3 class="font-semibold text-primary-navy mb-2">Menunggu Review</h3>
                <div class="relative">
                    <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-text-secondary"></i>
                    <input type="text" placeholder="Cari..." class="w-full pl-9 pr-4 py-1.5 border border-border rounded-lg text-sm focus:outline-none focus:border-primary-blue">
                </div>
            </div>
            <div class="flex-1 overflow-y-auto divide-y divide-border">
                <button class="w-full text-left p-4 hover:bg-gray-50 transition-colors bg-light-blue/10 border-l-4 border-l-primary-blue">
                    <div class="flex justify-between items-start mb-1">
                        <span class="font-semibold text-primary-navy">Siti Aminah</span>
                        <span class="text-xs text-text-secondary">2 jam lalu</span>
                    </div>
                    <p class="text-xs text-text-secondary">Teknik Informatika</p>
                </button>
                <button class="w-full text-left p-4 hover:bg-gray-50 transition-colors">
                    <div class="flex justify-between items-start mb-1">
                        <span class="font-semibold text-primary-navy">Ahmad Faisal</span>
                        <span class="text-xs text-text-secondary">Kemarin</span>
                    </div>
                    <p class="text-xs text-text-secondary">Sistem Informasi</p>
                </button>
            </div>
        </div>
    </div>

    <div class="lg:col-span-2">
        <div class="bg-surface border border-border rounded-xl shadow-sm p-6">
            <div class="flex justify-between items-start mb-6 border-b border-border pb-4">
                <div>
                    <h2 class="text-xl font-semibold text-primary-navy">Siti Aminah</h2>
                    <p class="text-sm text-text-secondary mt-1">1234567891 - Teknik Informatika</p>
                </div>
                <x-status-badge status="pending review" />
            </div>

            <div class="space-y-6">
                <!-- Catatan Anda Sebelumnya -->
                <div>
                    <h3 class="font-medium text-primary-navy mb-2 text-sm">Catatan Revisi Anda Saat Sidang:</h3>
                    <div class="p-4 bg-gray-50 rounded-lg text-sm text-text-secondary border border-border">
                        Perbaiki bab 4 terkait analisis data. Tambahkan referensi jurnal terbaru untuk tinjauan pustaka minimal 5 jurnal 3 tahun terakhir.
                    </div>
                </div>

                <!-- Dokumen Revisi -->
                <div>
                    <h3 class="font-medium text-primary-navy mb-3 text-sm">Dokumen Revisi (Final)</h3>
                    <div class="flex items-center justify-between p-3 border border-border rounded-lg hover:border-primary-blue transition-colors">
                        <div class="flex items-center gap-3">
                            <i data-lucide="file-text" class="w-8 h-8 text-primary-blue"></i>
                            <div>
                                <p class="text-sm font-medium text-primary-navy">Skripsi_Final_SitiAminah_Revisi.pdf</p>
                                <p class="text-xs text-text-secondary">Diunggah 2 jam lalu</p>
                            </div>
                        </div>
                        <button class="text-primary-blue hover:bg-blue-50 p-2 rounded-lg transition-colors">
                            <i data-lucide="download" class="w-5 h-5"></i>
                        </button>
                    </div>
                </div>

                <div class="pt-4 border-t border-border space-y-4">
                    <x-form.textarea label="Komentar (Opsional)" name="komentar" rows="3" placeholder="Tuliskan alasan jika ditolak, atau komentar persetujuan..." />
                    
                    <div class="flex gap-3 justify-end">
                        <button class="bg-red-50 text-danger border border-red-200 px-6 py-2 rounded-lg font-medium hover:bg-red-100 transition-colors">
                            Tolak Revisi
                        </button>
                        <button class="bg-success text-white px-6 py-2 rounded-lg font-medium hover:bg-green-600 transition-colors">
                            Setujui Revisi
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
