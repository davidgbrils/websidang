@extends('layouts.app')

@section('title', 'Jadwal Sidang')
@section('page_title', 'Jadwal Sidang')
@section('page_description', 'Informasi detail mengenai jadwal sidang skripsi Anda.')

@php
    $breadcrumbs = [
        ['label' => 'Mahasiswa', 'url' => '#'],
        ['label' => 'Jadwal Sidang']
    ];
    $hasSchedule = $jadwal && $jadwal->status === 'published';
    $penguji = $sidang?->penilai?->whereIn('pivot.role', ['penguji', 'penguji_1', 'penguji_2'])->values() ?? collect();
    $pembimbing = $sidang?->penilai?->firstWhere('pivot.role', 'pembimbing') ?? $mahasiswa?->pembimbing;
@endphp

@section('content')
<div class="space-y-6">
    @if(!$hasSchedule)
        <x-empty-state 
            icon="calendar-x" 
            title="Belum Ada Jadwal" 
            description="Jadwal sidang Anda belum ditetapkan. Silakan selesaikan pendaftaran dan tunggu verifikasi admin." 
        />
    @else
        <!-- Detail Jadwal -->
        <div class="bg-surface border border-border rounded-xl shadow-sm overflow-hidden">
            <div class="p-6 border-b border-border bg-gray-50/50 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-primary-navy">Jadwal Terpublikasi</h3>
                <x-status-badge status="published" />
            </div>
            
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Info Waktu & Tempat -->
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-lg bg-light-blue text-primary-blue flex items-center justify-center shrink-0">
                                <i data-lucide="calendar-clock" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <p class="text-sm text-text-secondary">Tanggal & Waktu</p>
                                <p class="text-base font-medium text-primary-navy mt-0.5">{{ $jadwal->tanggal->translatedFormat('l, d F Y') }}</p>
                                <p class="text-sm text-primary-navy mt-0.5">{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai ?? '-' }} WIB</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-lg bg-light-blue text-primary-blue flex items-center justify-center shrink-0">
                                <i data-lucide="map-pin" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <p class="text-sm text-text-secondary">Ruang Sidang</p>
                                <p class="text-base font-medium text-primary-navy mt-0.5">{{ $jadwal->ruang ?? 'Ruang belum ditentukan' }}</p>
                                <p class="text-sm text-primary-navy mt-0.5">{{ $jadwal->link_meeting ?? 'Sidang luring' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Tim Penguji & Pembimbing -->
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center shrink-0">
                                <i data-lucide="user-check" class="w-5 h-5 text-gray-500"></i>
                            </div>
                            <div>
                                <p class="text-sm text-text-secondary">Ketua Penguji (Penguji 1)</p>
                                <p class="text-base font-medium text-primary-navy mt-0.5">{{ $penguji->get(0)?->nama ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center shrink-0">
                                <i data-lucide="user-check" class="w-5 h-5 text-gray-500"></i>
                            </div>
                            <div>
                                <p class="text-sm text-text-secondary">Penguji 2</p>
                                <p class="text-base font-medium text-primary-navy mt-0.5">{{ $penguji->get(1)?->nama ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-full bg-blue-50 border border-blue-100 flex items-center justify-center shrink-0">
                                <i data-lucide="user" class="w-5 h-5 text-primary-blue"></i>
                            </div>
                            <div>
                                <p class="text-sm text-text-secondary">Dosen Pembimbing</p>
                                <p class="text-base font-medium text-primary-navy mt-0.5">{{ $pembimbing?->nama ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="p-4 border-t border-border bg-yellow-50 text-yellow-800 text-sm flex gap-2">
                <i data-lucide="info" class="w-5 h-5 shrink-0"></i>
                <p>Harap hadir 30 menit sebelum jadwal sidang dimulai dan membawa kelengkapan dokumen cetak (jika diperlukan).</p>
            </div>
        </div>
    @endif
</div>
@endsection
