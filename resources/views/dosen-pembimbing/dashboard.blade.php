@extends('layouts.app', ['role' => 'dosen_pembimbing'])

@section('title', 'Dashboard Dosen Pembimbing')
@section('page_title', 'Dashboard')
@section('page_description', 'Selamat datang, '.(auth()->user()->dosen?->nama ?? auth()->user()->name).'.')

@php
    $breadcrumbs = [
        ['label' => 'Dosen Pembimbing', 'url' => '#'],
        ['label' => 'Dashboard']
    ];
    $bimbingan = auth()->user()->dosen?->bimbingan()->with('prodi')->limit(5)->get() ?? collect();
@endphp

@section('content')
<div class="space-y-6">
    <!-- Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <x-stat-card title="Mahasiswa Bimbingan" :value="$bimbingan->count()" icon="users" color="primary-blue" />
        <x-stat-card title="Menunggu Persetujuan Sidang" value="3" icon="file-clock" color="warning" />
        <x-stat-card title="Jadwal Mendampingi Sidang" value="2" icon="calendar" color="success" />
        <x-stat-card title="Belum Input Nilai" value="1" icon="alert-circle" color="danger" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Panel: Bimbingan Aktif -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-surface border border-border rounded-xl shadow-sm p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold text-primary-navy">Progres Mahasiswa Bimbingan</h3>
                    <a href="/dosen-pembimbing/bimbingan-mahasiswa" class="text-sm text-primary-blue hover:underline font-medium">Lihat Semua</a>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-text-secondary">
                        <thead class="text-xs uppercase bg-gray-50 text-primary-navy font-medium border-b border-border">
                            <tr>
                                <th class="px-4 py-3">Mahasiswa</th>
                                <th class="px-4 py-3">Judul Skripsi</th>
                                <th class="px-4 py-3">Progress</th>
                                <th class="px-4 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            @forelse($bimbingan as $item)
                            <tr>
                                <td class="px-4 py-3">
                                    <p class="font-medium text-primary-navy">{{ $item->nama }}</p>
                                    <p class="text-xs">{{ $item->nim }}</p>
                                </td>
                                <td class="px-4 py-3 max-w-[200px] truncate" title="{{ $item->judul_skripsi }}">
                                    {{ $item->judul_skripsi ?? '-' }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="w-full bg-gray-200 rounded-full h-1.5 mt-1">
                                        <div class="bg-primary-blue h-1.5 rounded-full" style="width: 75%"></div>
                                    </div>
                                    <p class="text-[10px] mt-1 text-right">Bab 4 (75%)</p>
                                </td>
                                <td class="px-4 py-3"><x-status-badge status="active" text="Bimbingan" /></td>
                            </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-10 text-center text-text-secondary">Belum ada mahasiswa bimbingan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Side Panel: Persetujuan & Tugas -->
        <div class="space-y-6">
            <!-- Menunggu Persetujuan -->
            <div class="bg-surface border border-border rounded-xl shadow-sm overflow-hidden">
                <div class="p-4 border-b border-border bg-yellow-50/50 flex justify-between items-center">
                    <h3 class="font-semibold text-warning">Perlu Persetujuan Sidang</h3>
                    <span class="bg-yellow-100 text-warning text-xs font-bold px-2 py-0.5 rounded-full">3</span>
                </div>
                <div class="divide-y divide-border">
                    <div class="p-4 hover:bg-gray-50 transition-colors">
                        <div class="flex justify-between items-start mb-1">
                            <h4 class="text-sm font-medium text-primary-navy">Budi Santoso</h4>
                            <span class="text-xs text-text-secondary">Kemarin</span>
                        </div>
                        <p class="text-xs text-text-secondary">Mengajukan pendaftaran sidang skripsi.</p>
                        <div class="flex gap-2 mt-2">
                            <a href="/dosen-pembimbing/persetujuan-sidang" class="text-xs text-primary-blue hover:underline font-medium">Lihat Draft</a>
                            <button class="text-xs text-success hover:underline font-medium">Setujui</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
