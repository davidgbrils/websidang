@extends('layouts.app', ['role' => 'admin'])

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard')
@section('page_description', 'Ringkasan aktivitas Sidang Management System.')

@php
    $breadcrumbs = [
        ['label' => 'Admin', 'url' => '#'],
        ['label' => 'Dashboard']
    ];
@endphp

@section('content')
<div class="space-y-6">
    <!-- Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <x-stat-card title="Total Pendaftaran" value="128" icon="users" color="primary-blue" trend="up" trendValue="12%" />
        <x-stat-card title="Berkas Pending" value="34" icon="file-clock" color="warning" />
        <x-stat-card title="Sidang Hari Ini" value="8" icon="calendar" color="success" />
        <x-stat-card title="Revisi Terlambat" value="5" icon="alert-triangle" color="danger" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Chart/Table Area -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-surface border border-border rounded-xl shadow-sm p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold text-primary-navy">Jadwal Sidang Terdekat</h3>
                    <a href="/admin/penjadwalan-sidang" class="text-sm text-primary-blue hover:underline font-medium">Lihat Semua</a>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-text-secondary">
                        <thead class="text-xs uppercase bg-gray-50 text-primary-navy font-medium border-b border-border">
                            <tr>
                                <th class="px-4 py-3">Mahasiswa</th>
                                <th class="px-4 py-3">Tanggal</th>
                                <th class="px-4 py-3">Ruang</th>
                                <th class="px-4 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            <tr>
                                <td class="px-4 py-3">
                                    <p class="font-medium text-primary-navy">Budi Santoso</p>
                                    <p class="text-xs">1234567890</p>
                                </td>
                                <td class="px-4 py-3">20 Okt 2026, 09:00</td>
                                <td class="px-4 py-3">Ruang 101</td>
                                <td class="px-4 py-3"><x-status-badge status="published" text="Terjadwal" /></td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3">
                                    <p class="font-medium text-primary-navy">Siti Aminah</p>
                                    <p class="text-xs">1234567891</p>
                                </td>
                                <td class="px-4 py-3">20 Okt 2026, 13:00</td>
                                <td class="px-4 py-3">Ruang 102</td>
                                <td class="px-4 py-3"><x-status-badge status="published" text="Terjadwal" /></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Side Panel: Quick Actions & Alerts -->
        <div class="space-y-6">
            <!-- Quick Actions -->
            <div class="bg-surface border border-border rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-primary-navy mb-4">Aksi Cepat</h3>
                <div class="grid grid-cols-2 gap-3">
                    <a href="/admin/pendaftaran-berkas" class="flex flex-col items-center justify-center p-4 border border-border rounded-lg hover:bg-gray-50 hover:border-primary-blue transition-colors text-center group">
                        <i data-lucide="folder-search" class="w-6 h-6 text-primary-blue mb-2 group-hover:scale-110 transition-transform"></i>
                        <span class="text-xs font-medium text-primary-navy">Verifikasi Berkas</span>
                    </a>
                    <a href="/admin/penjadwalan-sidang" class="flex flex-col items-center justify-center p-4 border border-border rounded-lg hover:bg-gray-50 hover:border-primary-blue transition-colors text-center group">
                        <i data-lucide="calendar-plus" class="w-6 h-6 text-primary-blue mb-2 group-hover:scale-110 transition-transform"></i>
                        <span class="text-xs font-medium text-primary-navy">Buat Jadwal</span>
                    </a>
                    <a href="/admin/penilaian-publish-nilai" class="flex flex-col items-center justify-center p-4 border border-border rounded-lg hover:bg-gray-50 hover:border-primary-blue transition-colors text-center group">
                        <i data-lucide="award" class="w-6 h-6 text-primary-blue mb-2 group-hover:scale-110 transition-transform"></i>
                        <span class="text-xs font-medium text-primary-navy">Publish Nilai</span>
                    </a>
                    <a href="/admin/rekap-honor" class="flex flex-col items-center justify-center p-4 border border-border rounded-lg hover:bg-gray-50 hover:border-primary-blue transition-colors text-center group">
                        <i data-lucide="dollar-sign" class="w-6 h-6 text-primary-blue mb-2 group-hover:scale-110 transition-transform"></i>
                        <span class="text-xs font-medium text-primary-navy">Rekap Honor</span>
                    </a>
                </div>
            </div>

            <!-- Alerts -->
            <div class="bg-surface border border-border rounded-xl shadow-sm overflow-hidden">
                <div class="p-4 border-b border-border bg-gray-50/50">
                    <h3 class="font-semibold text-primary-navy">Perhatian Khusus</h3>
                </div>
                <div class="p-4 space-y-4">
                    <div class="flex gap-3">
                        <i data-lucide="alert-circle" class="w-5 h-5 text-warning shrink-0"></i>
                        <div>
                            <p class="text-sm font-medium text-primary-navy">12 Dosen Belum Input Nilai</p>
                            <p class="text-xs text-text-secondary mt-0.5">Sidang minggu lalu.</p>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <i data-lucide="alert-octagon" class="w-5 h-5 text-danger shrink-0"></i>
                        <div>
                            <p class="text-sm font-medium text-primary-navy">5 Mahasiswa Terlambat Revisi</p>
                            <p class="text-xs text-text-secondary mt-0.5">Melewati batas waktu 7 hari.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
