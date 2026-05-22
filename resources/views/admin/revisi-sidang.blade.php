@extends('layouts.app', ['role' => 'admin'])

@section('title', 'Revisi Sidang')
@section('page_title', 'Revisi Sidang')
@section('page_description', 'Pantau dan verifikasi pengumpulan dokumen revisi final.')

@php
    $breadcrumbs = [
        ['label' => 'Admin', 'url' => '#'],
        ['label' => 'Revisi Sidang']
    ];
@endphp

@section('content')
<x-data-table :headers="['Mahasiswa', 'Deadline', 'Sisa Waktu', 'Status Revisi', 'Ttd Dosen', 'Aksi']">
    <tr>
        <td class="px-6 py-4">
            <p class="font-medium text-primary-navy">Budi Santoso</p>
            <p class="text-xs text-text-secondary">Sistem Informasi</p>
        </td>
        <td class="px-6 py-4">27 Okt 2026</td>
        <td class="px-6 py-4"><span class="text-warning font-medium">3 Hari</span></td>
        <td class="px-6 py-4"><x-status-badge status="pending review" text="Menunggu Verifikasi" /></td>
        <td class="px-6 py-4">
            <span class="inline-flex items-center gap-1 text-xs font-medium text-success bg-green-50 px-2 py-1 rounded">
                <i data-lucide="check" class="w-3 h-3"></i> Lengkap
            </span>
        </td>
        <td class="px-6 py-4">
            <button class="bg-primary-blue text-white px-3 py-1.5 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                Verifikasi
            </button>
        </td>
    </tr>
    <tr>
        <td class="px-6 py-4">
            <p class="font-medium text-primary-navy">Siti Aminah</p>
            <p class="text-xs text-text-secondary">Teknik Informatika</p>
        </td>
        <td class="px-6 py-4">25 Okt 2026</td>
        <td class="px-6 py-4"><span class="text-danger font-medium">1 Hari</span></td>
        <td class="px-6 py-4"><x-status-badge status="pending" text="Belum Kumpul" /></td>
        <td class="px-6 py-4">
            <span class="inline-flex items-center gap-1 text-xs font-medium text-gray-500 bg-gray-100 px-2 py-1 rounded">
                -
            </span>
        </td>
        <td class="px-6 py-4">
            <button class="border border-border text-text-secondary px-3 py-1.5 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors">
                Ingatkan
            </button>
        </td>
    </tr>
</x-data-table>
@endsection
