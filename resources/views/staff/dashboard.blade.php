@extends('layouts.app', ['role' => 'staff'])

@section('title', 'Dashboard Staff')
@section('page_title', 'Dashboard')
@section('page_description', 'Pantau jadwal persiapan ruangan dan dokumen fisik sidang hari ini.')

@php
    $breadcrumbs = [
        ['label' => 'Staff', 'url' => '#'],
        ['label' => 'Dashboard']
    ];
@endphp

@section('content')
<div class="space-y-6">
    <!-- Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <x-stat-card title="Total Sidang Hari Ini" value="8" icon="calendar" color="primary-blue" />
        <x-stat-card title="Ruangan Siap" value="5/8" icon="check-square" color="success" />
        <x-stat-card title="Dokumen Belum Diambil" value="2" icon="file-text" color="warning" />
    </div>

    <!-- Main Panel: Jadwal Hari Ini -->
    <div class="bg-surface border border-border rounded-xl shadow-sm overflow-hidden">
        <div class="p-4 border-b border-border bg-gray-50/50 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-primary-navy">Jadwal Sidang & Persiapan (Hari Ini)</h3>
            <a href="/staff/persiapan-ruangan" class="text-sm text-primary-blue hover:underline font-medium">Lihat Semua Tugas</a>
        </div>
        
        <x-data-table :headers="['Waktu & Ruang', 'Mahasiswa', 'Status Ruangan', 'Status Dokumen Fisik', 'Aksi']">
            <tr>
                <td class="px-6 py-4">
                    <p class="font-medium text-primary-navy">09:00 - 11:00</p>
                    <p class="text-xs font-bold text-primary-navy mt-1">Ruang 101</p>
                </td>
                <td class="px-6 py-4">
                    <p class="font-medium text-primary-navy">Budi Santoso</p>
                    <p class="text-xs text-text-secondary mt-1">SI</p>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2">
                        <i data-lucide="check-circle" class="w-4 h-4 text-success"></i>
                        <span class="text-sm font-medium text-success">Siap</span>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2">
                        <i data-lucide="check-circle" class="w-4 h-4 text-success"></i>
                        <span class="text-sm font-medium text-success">Sudah Diambil</span>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <button class="text-text-secondary px-3 py-1.5 rounded-lg text-sm font-medium border border-border hover:bg-gray-50 transition-colors">
                        Detail
                    </button>
                </td>
            </tr>
            <tr>
                <td class="px-6 py-4">
                    <p class="font-medium text-primary-navy">13:00 - 15:00</p>
                    <p class="text-xs font-bold text-primary-navy mt-1">Ruang 102</p>
                </td>
                <td class="px-6 py-4">
                    <p class="font-medium text-primary-navy">Siti Aminah</p>
                    <p class="text-xs text-text-secondary mt-1">TI</p>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2">
                        <i data-lucide="alert-circle" class="w-4 h-4 text-warning"></i>
                        <span class="text-sm font-medium text-warning">Perlu Disiapkan</span>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2">
                        <i data-lucide="clock" class="w-4 h-4 text-text-secondary"></i>
                        <span class="text-sm text-text-secondary">Belum Diambil</span>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <button class="bg-primary-blue text-white px-3 py-1.5 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                        Update Status
                    </button>
                </td>
            </tr>
        </x-data-table>
    </div>
</div>
@endsection
