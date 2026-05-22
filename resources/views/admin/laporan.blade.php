@extends('layouts.app', ['role' => 'admin'])

@section('title', 'Laporan & Statistik')
@section('page_title', 'Laporan & Statistik')
@section('page_description', 'Pantau performa kelulusan dan statistik pelaksanaan sidang.')

@php
    $breadcrumbs = [
        ['label' => 'Admin', 'url' => '#'],
        ['label' => 'Laporan']
    ];
@endphp

@section('content')
<div class="space-y-6">
    <!-- Filter Bar -->
    <div class="bg-surface border border-border rounded-xl shadow-sm p-4 flex flex-wrap gap-4 items-end">
        <div class="flex-1 min-w-[200px]">
            <x-form.select label="Program Studi" name="prodi">
                <option value="all">Semua Program Studi</option>
                <option value="ti">Teknik Informatika</option>
                <option value="si">Sistem Informasi</option>
            </x-form.select>
        </div>
        <div class="flex-1 min-w-[200px]">
            <x-form.select label="Periode" name="periode">
                <option value="2026-1">Ganjil 2026/2027</option>
                <option value="2025-2">Genap 2025/2026</option>
            </x-form.select>
        </div>
        <div class="mb-4">
            <button class="bg-primary-blue text-white px-6 py-2.5 rounded-lg font-medium hover:bg-blue-700 transition-colors">
                Terapkan Filter
            </button>
        </div>
    </div>

    <!-- Overview Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <x-stat-card title="Total Lulus" value="142" icon="graduation-cap" color="success" />
        <x-stat-card title="Rata-rata Nilai" value="84.5" icon="trending-up" color="primary-blue" />
        <x-stat-card title="Tepat Waktu" value="85%" icon="clock" color="warning" />
        <x-stat-card title="Tidak Lulus" value="3" icon="x-circle" color="danger" />
    </div>

    <!-- Charts Area (Dummy representation) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-surface border border-border rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-primary-navy mb-4">Distribusi Nilai</h3>
            <div class="h-64 flex items-end justify-between gap-2 border-b border-l border-border pb-2 pl-2">
                <!-- Dummy Bars -->
                <div class="w-1/6 bg-blue-100 rounded-t flex flex-col justify-end group"><div class="bg-primary-blue w-full rounded-t" style="height: 10%"></div><span class="text-xs text-center mt-2">C</span></div>
                <div class="w-1/6 bg-blue-100 rounded-t flex flex-col justify-end group"><div class="bg-primary-blue w-full rounded-t" style="height: 30%"></div><span class="text-xs text-center mt-2">B</span></div>
                <div class="w-1/6 bg-blue-100 rounded-t flex flex-col justify-end group"><div class="bg-primary-blue w-full rounded-t" style="height: 45%"></div><span class="text-xs text-center mt-2">B+</span></div>
                <div class="w-1/6 bg-blue-100 rounded-t flex flex-col justify-end group"><div class="bg-primary-blue w-full rounded-t" style="height: 60%"></div><span class="text-xs text-center mt-2">A-</span></div>
                <div class="w-1/6 bg-blue-100 rounded-t flex flex-col justify-end group"><div class="bg-primary-blue w-full rounded-t" style="height: 80%"></div><span class="text-xs text-center mt-2">A</span></div>
            </div>
        </div>

        <div class="bg-surface border border-border rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-primary-navy mb-4">Tren Pendaftaran per Bulan</h3>
            <div class="h-64 flex items-center justify-center border border-dashed border-border rounded text-text-secondary">
                [Area Grafik Garis]
            </div>
        </div>
    </div>
</div>
@endsection
