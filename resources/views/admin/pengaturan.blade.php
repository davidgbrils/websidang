@extends('layouts.app', ['role' => 'admin'])

@section('title', 'Pengaturan Sistem')
@section('page_title', 'Pengaturan Sistem')
@section('page_description', 'Konfigurasi umum aplikasi Sidang Management System.')

@php
    $breadcrumbs = [
        ['label' => 'Admin', 'url' => '#'],
        ['label' => 'Pengaturan']
    ];
@endphp

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
    <!-- Menu Settings -->
    <div class="lg:col-span-1">
        <div class="bg-surface border border-border rounded-xl shadow-sm overflow-hidden sticky top-24">
            <nav class="flex flex-col">
                <a href="#umum" class="px-4 py-3 bg-light-blue/20 text-primary-blue border-l-4 border-primary-blue font-medium flex items-center gap-3">
                    <i data-lucide="settings" class="w-4 h-4"></i>
                    Umum
                </a>
                <a href="#periode" class="px-4 py-3 text-text-secondary hover:bg-gray-50 hover:text-primary-navy border-l-4 border-transparent font-medium flex items-center gap-3 transition-colors">
                    <i data-lucide="calendar" class="w-4 h-4"></i>
                    Periode Akademik
                </a>
                <a href="#honor" class="px-4 py-3 text-text-secondary hover:bg-gray-50 hover:text-primary-navy border-l-4 border-transparent font-medium flex items-center gap-3 transition-colors">
                    <i data-lucide="dollar-sign" class="w-4 h-4"></i>
                    Standar Honor
                </a>
                <a href="#notifikasi" class="px-4 py-3 text-text-secondary hover:bg-gray-50 hover:text-primary-navy border-l-4 border-transparent font-medium flex items-center gap-3 transition-colors">
                    <i data-lucide="mail" class="w-4 h-4"></i>
                    Email & Notifikasi
                </a>
            </nav>
        </div>
    </div>

    <!-- Content Settings -->
    <div class="lg:col-span-3 space-y-6">
        <!-- Pengaturan Umum -->
        <div id="umum" class="bg-surface border border-border rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-primary-navy mb-4 border-b border-border pb-2">Pengaturan Umum</h3>
            
            <form action="{{ route('admin.pengaturan') }}" method="GET" class="space-y-6">
                <div class="space-y-4 max-w-2xl">
                    <x-form.input label="Nama Universitas" name="univ_name" value="Universitas Teknologi Maju" />
                    <x-form.input label="Nama Fakultas" name="fakultas_name" value="Fakultas Teknologi Informasi" />
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <x-form.input label="Tahun Ajaran Aktif" name="tahun_ajaran" value="2026/2027" />
                        <x-form.select label="Semester Aktif" name="semester">
                            <option value="ganjil" selected>Ganjil</option>
                            <option value="genap">Genap</option>
                        </x-form.select>
                    </div>

                    <div class="p-4 bg-gray-50 rounded-lg border border-border space-y-4">
                        <h4 class="font-medium text-primary-navy text-sm">Batas Waktu</h4>
                        <div class="flex items-center justify-between">
                            <label class="text-sm text-text-secondary">Batas Waktu Revisi Mahasiswa (Hari)</label>
                            <input type="number" class="w-20 px-3 py-1.5 border border-border rounded text-center" value="7">
                        </div>
                        <div class="flex items-center justify-between">
                            <label class="text-sm text-text-secondary">Batas Waktu Input Nilai Dosen (Jam)</label>
                            <input type="number" class="w-20 px-3 py-1.5 border border-border rounded text-center" value="48">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end pt-4 border-t border-border">
                    <button type="submit" class="bg-primary-blue text-white px-6 py-2 rounded-lg font-medium hover:bg-blue-700 transition-colors">
                        Simpan Peraturan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
