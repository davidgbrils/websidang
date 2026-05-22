@extends('layouts.app', ['role' => 'dosen_penguji'])

@section('title', 'Dashboard Dosen Penguji')
@section('page_title', 'Dashboard')
@section('page_description', 'Selamat datang, Dr. Alan Turing, M.Kom.')

@php
    $breadcrumbs = [
        ['label' => 'Dosen Penguji', 'url' => '#'],
        ['label' => 'Dashboard']
    ];
@endphp

@section('content')
<div class="space-y-6">
    <!-- Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <x-stat-card title="Jadwal Menguji (Bulan Ini)" value="8" icon="calendar" color="primary-blue" />
        <x-stat-card title="Belum Input Nilai" value="2" icon="alert-circle" color="warning" />
        <x-stat-card title="Menunggu Review Revisi" value="4" icon="file-clock" color="danger" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Panel: Jadwal Terdekat -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-surface border border-border rounded-xl shadow-sm p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold text-primary-navy">Jadwal Menguji Terdekat</h3>
                    <a href="/dosen-penguji/jadwal-menguji" class="text-sm text-primary-blue hover:underline font-medium">Lihat Semua</a>
                </div>
                
                <div class="space-y-4">
                    <!-- Schedule Card -->
                    <div class="border border-border rounded-xl p-4 hover:shadow-md transition-shadow bg-light-blue/10 border-l-4 border-l-primary-blue">
                        <div class="flex flex-col sm:flex-row justify-between gap-4">
                            <div>
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="text-sm font-medium text-primary-blue bg-blue-100 px-2 py-0.5 rounded">Ketua Penguji</span>
                                    <span class="text-sm text-text-secondary"><i data-lucide="clock" class="w-4 h-4 inline mb-0.5"></i> Besok, 09:00 WIB</span>
                                </div>
                                <h4 class="font-semibold text-primary-navy">Budi Santoso (1234567890)</h4>
                                <p class="text-sm text-text-secondary mt-1">Sistem Informasi</p>
                                <p class="text-sm font-medium text-primary-navy mt-2">Judul: Implementasi Machine Learning pada Sistem Prediksi Kelulusan</p>
                            </div>
                            <div class="flex flex-col items-end justify-between shrink-0">
                                <div class="text-right">
                                    <p class="text-sm font-medium text-primary-navy">Ruang 101</p>
                                    <p class="text-xs text-text-secondary">Gedung A</p>
                                </div>
                                <a href="/dosen-penguji/penilaian-sidang" class="mt-4 bg-primary-blue text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                                    Buka Panel Penilaian
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Side Panel: To-do & Tasks -->
        <div class="space-y-6">
            <!-- Menunggu Review Revisi -->
            <div class="bg-surface border border-border rounded-xl shadow-sm p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-primary-navy">Tugas Review Revisi</h3>
                    <span class="bg-red-100 text-danger text-xs font-bold px-2 py-1 rounded-full">4</span>
                </div>
                <div class="space-y-3">
                    <div class="p-3 border border-border rounded-lg hover:bg-gray-50 transition-colors">
                        <div class="flex justify-between items-start mb-1">
                            <h4 class="text-sm font-medium text-primary-navy">Siti Aminah</h4>
                            <span class="text-xs text-text-secondary">2 hari lalu</span>
                        </div>
                        <p class="text-xs text-text-secondary">Teknik Informatika</p>
                        <a href="/dosen-penguji/revisi-mahasiswa" class="text-xs text-primary-blue hover:underline font-medium mt-2 inline-block">Review Sekarang</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
