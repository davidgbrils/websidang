@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')
@section('page_title', 'Dashboard')
@section('page_description', 'Selamat datang kembali, '.(auth()->user()->name ?? 'Mahasiswa').'!')

@php
    $breadcrumbs = [
        ['label' => 'Mahasiswa', 'url' => '#'],
        ['label' => 'Dashboard']
    ];
    $berkas = $pendaftaran?->berkas ?? collect();
    $approvedCount = $berkas->where('status', 'approved')->count();
    $pendingCount = $berkas->where('status', 'pending')->count();
    $rejectedCount = $berkas->where('status', 'rejected')->count();
    $jadwalLabel = $jadwal?->status === 'published' ? $jadwal->tanggal->translatedFormat('d M Y') : 'Belum Ada';
    $nilaiLabel = $nilaiPublish?->published_at ? ($nilaiPublish->grade.' / '.$nilaiPublish->rata_rata) : 'Belum Publish';
@endphp

@section('content')
<div class="space-y-6">
    <!-- Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <x-stat-card title="Status Pendaftaran" :value="$pendaftaran?->status ? ucwords(str_replace('_', ' ', $pendaftaran->status)) : 'Belum Daftar'" icon="check-circle" color="success" />
        <x-stat-card title="Berkas Persyaratan" :value="$approvedCount.' Approved / '.$pendingCount.' Pending / '.$rejectedCount.' Rejected'" icon="folder-check" color="primary-blue" />
        <x-stat-card title="Jadwal Sidang" :value="$jadwalLabel" icon="calendar" color="warning" />
        <x-stat-card title="Nilai Sidang" :value="$nilaiLabel" icon="award" color="disabled" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Panel: Timeline Progress -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-surface border border-border rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-primary-navy mb-6">Progress Sidang Skripsi</h3>
                
                <x-timeline :items="[
                    [
                        'title' => 'Pendaftaran Sidang', 
                        'date' => $pendaftaran?->submitted_at?->format('d M Y') ?? '-', 
                        'description' => $pendaftaran ? 'Status pendaftaran: '.ucwords(str_replace('_', ' ', $pendaftaran->status)).'.' : 'Belum ada pendaftaran sidang.',
                        'type' => $pendaftaran ? 'success' : 'disabled',
                        'icon' => 'check-circle'
                    ],
                    [
                        'title' => 'Pemeriksaan Berkas', 
                        'date' => $pendaftaran?->verified_at?->format('d M Y') ?? '-', 
                        'description' => $berkas->isNotEmpty() ? $approvedCount.' berkas approved, '.$pendingCount.' pending, '.$rejectedCount.' rejected.' : 'Belum ada berkas diunggah.',
                        'type' => $approvedCount > 0 ? 'success' : 'warning',
                        'icon' => 'folder-check'
                    ],
                    [
                        'title' => 'Penjadwalan Sidang', 
                        'date' => $jadwal?->tanggal?->format('d M Y') ?? '-', 
                        'description' => $jadwal?->status === 'published' ? 'Jadwal sidang telah dipublish.' : 'Menunggu jadwal dipublish admin.',
                        'content' => $jadwal ? (($jadwal->ruang ?? 'Ruang belum ditentukan').' · '.$jadwal->jam_mulai.' - '.($jadwal->jam_selesai ?? '-')) : null,
                        'type' => $jadwal?->status === 'published' ? 'success' : 'warning',
                        'icon' => 'calendar'
                    ],
                    [
                        'title' => 'Pelaksanaan Sidang', 
                        'date' => '-', 
                        'description' => 'Menunggu jadwal pelaksanaan sidang.',
                        'type' => 'disabled',
                        'icon' => 'play-circle'
                    ]
                ]" />
            </div>
        </div>

        <!-- Side Panel: To-do & Notifications -->
        <div class="space-y-6">
            <!-- To-do List -->
            <div class="bg-surface border border-border rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-primary-navy mb-4">To-Do List</h3>
                <div class="space-y-3">
                    <label class="flex items-start gap-3 p-3 border border-border rounded-lg bg-gray-50/50 opacity-60">
                        <input type="checkbox" checked disabled class="mt-1 rounded border-gray-300 text-primary-blue shadow-sm focus:ring-primary-blue">
                        <div>
                            <span class="text-sm font-medium text-text-secondary line-through">Upload Bukti Pembayaran</span>
                        </div>
                    </label>
                    <label class="flex items-start gap-3 p-3 border border-primary-blue bg-light-blue/20 rounded-lg cursor-pointer">
                        <input type="checkbox" class="mt-1 rounded border-gray-300 text-primary-blue shadow-sm focus:ring-primary-blue">
                        <div>
                            <span class="text-sm font-medium text-primary-navy">Siapkan Draft Presentasi</span>
                            <p class="text-xs text-text-secondary mt-1">Deadline: 19 Okt 2026</p>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Recent Notifications -->
            <div class="bg-surface border border-border rounded-xl shadow-sm overflow-hidden">
                <div class="p-4 border-b border-border bg-gray-50/50">
                    <h3 class="font-semibold text-primary-navy">Notifikasi Terbaru</h3>
                </div>
                <div>
                    @forelse($latestNotifications ?? collect() as $notification)
                        <x-notification-item :title="$notification->title" :time="$notification->created_at->diffForHumans()" :is-new="is_null($notification->read_at)" type="info">
                            {{ $notification->message ?? $notification->body }}
                        </x-notification-item>
                    @empty
                        <div class="p-5 text-sm text-text-secondary text-center">Belum ada notifikasi.</div>
                    @endforelse
                </div>
                <div class="p-3 border-t border-border text-center bg-gray-50/50">
                    <a href="/mahasiswa/notifikasi" class="text-sm text-primary-blue hover:underline font-medium">Lihat Semua</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
