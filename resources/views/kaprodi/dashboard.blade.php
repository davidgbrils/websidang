@extends('layouts.app', ['role' => 'kaprodi'])

@section('title', 'Dashboard Kaprodi')
@section('page_title', 'Dashboard')
@section('page_description', 'Monitoring kegiatan akademik dan sidang program studi.')

@php
    $breadcrumbs = [
        ['label' => 'Kaprodi', 'url' => '#'],
        ['label' => 'Dashboard']
    ];
@endphp

@section('content')
<div class="space-y-6">
    <!-- Filter Prodi -->
    <div class="bg-surface border border-border rounded-xl shadow-sm p-4 flex items-center justify-between">
        <h3 class="font-semibold text-primary-navy">Overview Program Studi</h3>
        <select class="border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-primary-blue bg-white">
            <option>Sistem Informasi (S1)</option>
            <option>Teknik Informatika (S1)</option>
        </select>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <x-stat-card title="Mahasiswa Tingkat Akhir" value="245" icon="users" color="primary-blue" />
        <x-stat-card title="Sedang Skripsi" value="128" icon="book-open" color="warning" />
        <x-stat-card title="Siap Sidang" value="34" icon="check-circle" color="success" />
        <x-stat-card title="Lulus Bulan Ini" value="12" icon="award" color="primary-navy" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Panel: Laporan Singkat -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-surface border border-border rounded-xl shadow-sm p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold text-primary-navy">Jadwal Sidang Minggu Ini</h3>
                    <a href="/kaprodi/monitoring-sidang" class="text-sm text-primary-blue hover:underline font-medium">Lihat Lengkap</a>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-text-secondary">
                        <thead class="text-xs uppercase bg-gray-50 text-primary-navy font-medium border-b border-border">
                            <tr>
                                <th class="px-4 py-3">Hari, Tanggal</th>
                                <th class="px-4 py-3">Jumlah Sidang</th>
                                <th class="px-4 py-3">Mahasiswa Terlibat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            <tr>
                                <td class="px-4 py-3 font-medium text-primary-navy">Senin, 20 Okt 2026</td>
                                <td class="px-4 py-3">5 Sidang</td>
                                <td class="px-4 py-3">Budi, Aminah, dkk</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3 font-medium text-primary-navy">Selasa, 21 Okt 2026</td>
                                <td class="px-4 py-3">3 Sidang</td>
                                <td class="px-4 py-3">Faisal, dkk</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Side Panel -->
        <div class="space-y-6">
            <!-- Quick Links -->
            <div class="bg-surface border border-border rounded-xl shadow-sm p-6">
                <h3 class="font-semibold text-primary-navy mb-4">Akses Cepat</h3>
                <div class="space-y-2">
                    <a href="/kaprodi/monitoring-sidang" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 transition-colors border border-border">
                        <i data-lucide="monitor" class="w-5 h-5 text-primary-blue"></i>
                        <span class="text-sm font-medium text-primary-navy">Monitoring Sidang</span>
                    </a>
                    <a href="/kaprodi/laporan-kelulusan" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 transition-colors border border-border">
                        <i data-lucide="file-bar-chart-2" class="w-5 h-5 text-success"></i>
                        <span class="text-sm font-medium text-primary-navy">Laporan Kelulusan</span>
                    </a>
                    <a href="/kaprodi/kinerja-dosen" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 transition-colors border border-border">
                        <i data-lucide="users-2" class="w-5 h-5 text-warning"></i>
                        <span class="text-sm font-medium text-primary-navy">Kinerja Dosen</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
