@extends('layouts.app', ['role' => 'kaprodi'])

@section('title', 'Laporan Kelulusan')
@section('page_title', 'Laporan Kelulusan')
@section('page_description', 'Laporan rekapitulasi nilai dan tingkat kelulusan mahasiswa.')

@php
    $breadcrumbs = [
        ['label' => 'Kaprodi', 'url' => '#'],
        ['label' => 'Laporan Kelulusan']
    ];
@endphp

@section('page_actions')
    <button class="flex items-center gap-2 bg-primary-blue text-white px-4 py-2 rounded-lg font-medium hover:bg-blue-700 transition-colors">
        <i data-lucide="download" class="w-4 h-4"></i>
        <span>Unduh Laporan (PDF)</span>
    </button>
@endsection

@section('content')
<div class="space-y-6">
    <div class="bg-surface border border-border rounded-xl shadow-sm p-4 flex gap-4">
        <x-form.select name="periode" class="min-w-[200px]">
            <option value="2026-1" selected>Ganjil 2026/2027</option>
            <option value="2025-2">Genap 2025/2026</option>
        </x-form.select>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <x-stat-card title="Mahasiswa Lulus" value="45" icon="graduation-cap" color="success" />
        <x-stat-card title="Rata-rata Nilai" value="82.4" icon="trending-up" color="primary-blue" />
        <x-stat-card title="Lulus Cumlaude" value="12" icon="award" color="warning" />
    </div>

    <div class="bg-surface border border-border rounded-xl shadow-sm overflow-hidden">
        <div class="p-4 border-b border-border bg-gray-50/50">
            <h3 class="font-semibold text-primary-navy">Daftar Lulusan</h3>
        </div>
        <x-data-table :headers="['NIM', 'Nama Mahasiswa', 'Judul Skripsi', 'Nilai Akhir', 'Predikat']">
            <tr>
                <td class="px-6 py-4">1234567890</td>
                <td class="px-6 py-4 font-medium text-primary-navy">Budi Santoso</td>
                <td class="px-6 py-4 max-w-xs truncate">Implementasi Machine Learning...</td>
                <td class="px-6 py-4 font-bold text-primary-navy">86.5</td>
                <td class="px-6 py-4"><span class="text-success font-medium text-sm">Sangat Memuaskan</span></td>
            </tr>
        </x-data-table>
    </div>
</div>
@endsection
