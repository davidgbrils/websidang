@extends('layouts.app')

@section('title', 'Nilai Sidang')
@section('page_title', 'Nilai Sidang')
@section('page_description', 'Lihat hasil penilaian sidang skripsi Anda.')

@php
    $breadcrumbs = [
        ['label' => 'Mahasiswa', 'url' => '#'],
        ['label' => 'Nilai Sidang']
    ];
    $hasGrade = $nilaiPublish && $nilaiPublish->published_at;
@endphp

@section('content')
<div class="space-y-6">
    @if(!$hasGrade)
        <x-empty-state 
            icon="award" 
            title="Nilai Belum Tersedia" 
            description="Nilai sidang Anda belum dipublikasikan oleh admin. Silakan cek kembali nanti." 
        />
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Nilai Akhir Card -->
            <div class="lg:col-span-1">
                <div class="bg-surface border border-border rounded-xl shadow-sm p-6 text-center h-full flex flex-col justify-center">
                    <h3 class="text-lg font-medium text-text-secondary mb-4">Nilai Akhir</h3>
                    <div class="text-6xl font-bold text-primary-navy mb-2">{{ number_format($nilaiPublish->rata_rata, 2) }}</div>
                    <div class="text-3xl font-semibold text-success mb-6">{{ $nilaiPublish->grade }}</div>
                    <div class="inline-block">
                        <x-status-badge status="published" text="Nilai Dipublish" />
                    </div>
                </div>
            </div>

            <!-- Detail Nilai -->
            <div class="lg:col-span-2">
                <div class="bg-surface border border-border rounded-xl shadow-sm overflow-hidden h-full">
                    <div class="p-4 border-b border-border bg-gray-50/50">
                        <h3 class="font-semibold text-primary-navy">Catatan Penilaian</h3>
                    </div>
                    <div class="p-6 space-y-6">
                        @forelse($sidang?->nilai ?? collect() as $nilai)
                            <div>
                                <h4 class="text-sm font-medium text-text-secondary mb-2">Catatan {{ $nilai->dosen?->nama ?? 'Penilai' }}</h4>
                                <div class="p-4 bg-gray-50 rounded-lg text-sm text-primary-navy border border-border">
                                    {{ $nilai->catatan ?: 'Tidak ada catatan.' }}
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-text-secondary">Catatan penilai belum tersedia.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-surface border border-border rounded-xl shadow-sm p-6 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div>
                <h3 class="font-semibold text-primary-navy">Selanjutnya: Revisi Sidang</h3>
                <p class="text-sm text-text-secondary mt-1">Anda memiliki waktu 7 hari untuk mengumpulkan dokumen revisi final.</p>
            </div>
            <a href="/mahasiswa/revisi-sidang" class="bg-primary-blue text-white px-6 py-2 rounded-lg font-medium hover:bg-blue-700 transition-colors whitespace-nowrap">
                Buka Halaman Revisi
            </a>
        </div>
    @endif
</div>
@endsection
