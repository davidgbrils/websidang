@extends('layouts.app', ['role' => 'dosen_pembimbing'])

@section('title', 'Persetujuan Sidang')
@section('page_title', 'Persetujuan Sidang')
@section('page_description', 'Verifikasi draft skripsi dan berikan persetujuan untuk pendaftaran sidang.')

@php
    $breadcrumbs = [
        ['label' => 'Dosen Pembimbing', 'url' => '#'],
        ['label' => 'Persetujuan Sidang']
    ];
@endphp

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-1 space-y-6">
        <div class="bg-surface border border-border rounded-xl shadow-sm overflow-hidden flex flex-col h-[500px]">
            <div class="p-4 border-b border-border bg-gray-50/50">
                <h3 class="font-semibold text-primary-navy mb-2">Permohonan Persetujuan</h3>
            </div>
            <div class="flex-1 overflow-y-auto divide-y divide-border">
                <button class="w-full text-left p-4 hover:bg-gray-50 transition-colors bg-light-blue/10 border-l-4 border-l-primary-blue">
                    <div class="flex justify-between items-start mb-1">
                        <span class="font-semibold text-primary-navy">Budi Santoso</span>
                        <span class="text-xs text-text-secondary">Kemarin</span>
                    </div>
                    <p class="text-xs text-text-secondary mt-1"><x-status-badge status="pending" text="Menunggu" /></p>
                </button>
            </div>
        </div>
    </div>

    <div class="lg:col-span-2">
        <div class="bg-surface border border-border rounded-xl shadow-sm p-6">
            <div class="flex justify-between items-start mb-6 border-b border-border pb-4">
                <div>
                    <h2 class="text-xl font-semibold text-primary-navy">Budi Santoso</h2>
                    <p class="text-sm text-text-secondary mt-1">1234567890 - Sistem Informasi</p>
                </div>
            </div>

            <div class="space-y-6">
                <div>
                    <h3 class="font-medium text-primary-navy mb-2 text-sm">Judul Skripsi</h3>
                    <p class="text-sm text-text-secondary bg-gray-50 p-3 rounded-lg border border-border">Implementasi Machine Learning pada Sistem Prediksi Kelulusan Mahasiswa Berbasis Web</p>
                </div>

                <div>
                    <h3 class="font-medium text-primary-navy mb-3 text-sm">Dokumen Draft Skripsi (Final)</h3>
                    <div class="flex items-center justify-between p-3 border border-border rounded-lg hover:border-primary-blue transition-colors">
                        <div class="flex items-center gap-3">
                            <i data-lucide="file-text" class="w-8 h-8 text-primary-blue"></i>
                            <div>
                                <p class="text-sm font-medium text-primary-navy">Draft_Skripsi_Budi_Final.pdf</p>
                                <p class="text-xs text-text-secondary">Diunggah kemarin, 14:30 WIB</p>
                            </div>
                        </div>
                        <button class="text-primary-blue hover:bg-blue-50 p-2 rounded-lg transition-colors">
                            <i data-lucide="download" class="w-5 h-5"></i>
                        </button>
                    </div>
                </div>

                <div class="pt-4 border-t border-border space-y-4">
                    <div class="bg-blue-50 text-primary-navy p-4 rounded-lg border border-blue-200 text-sm">
                        <p class="font-medium mb-1">Konfirmasi Persetujuan</p>
                        <p>Dengan menekan tombol Setujui, Anda menyatakan bahwa skripsi mahasiswa ini telah layak untuk disidangkan.</p>
                    </div>
                    
                    <div class="flex gap-3 justify-end">
                        <button class="bg-white border border-border text-text-secondary px-6 py-2 rounded-lg font-medium hover:bg-gray-50 transition-colors">
                            Tolak (Bimbingan Ulang)
                        </button>
                        <button class="bg-primary-blue text-white px-6 py-2 rounded-lg font-medium hover:bg-blue-700 transition-colors">
                            Setujui untuk Sidang
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
