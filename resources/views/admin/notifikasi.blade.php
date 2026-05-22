@extends('layouts.app', ['role' => 'admin'])

@section('title', 'Notifikasi Sistem')
@section('page_title', 'Notifikasi Sistem')
@section('page_description', 'Pemberitahuan aktivitas penting dalam sistem.')

@php
    $breadcrumbs = [
        ['label' => 'Admin', 'url' => '#'],
        ['label' => 'Notifikasi']
    ];
@endphp

@section('page_actions')
    <button class="text-sm font-medium text-primary-blue hover:underline">Tandai Semua Dibaca</button>
@endsection

@section('content')
<div class="bg-surface border border-border rounded-xl shadow-sm overflow-hidden max-w-4xl">
    <div class="divide-y divide-border">
        <x-notification-item title="Pendaftaran Sidang Baru" time="10 menit yang lalu" isNew="true" type="info">
            Mahasiswa Budi Santoso (1234567890) telah mensubmit pendaftaran sidang skripsi. Menunggu verifikasi berkas.
        </x-notification-item>
        <x-notification-item title="Revisi Final Diunggah" time="1 jam yang lalu" isNew="true" type="info">
            Mahasiswa Siti Aminah telah mengunggah dokumen revisi final. Menunggu review admin.
        </x-notification-item>
        <x-notification-item title="Input Nilai Selesai" time="Kemarin, 15:30" type="success">
            Dr. Alan Turing telah menyelesaikan input nilai untuk sidang mahasiswa Budi Santoso. Nilai siap dipublish.
        </x-notification-item>
        <x-notification-item title="Pengingat: 5 Mahasiswa Terlambat Revisi" time="Kemarin, 08:00" type="danger">
            Terdapat 5 mahasiswa yang telah melewati batas waktu pengumpulan revisi (7 hari). Silakan cek halaman Revisi Sidang.
        </x-notification-item>
    </div>
    
    <div class="p-4 flex justify-center border-t border-border">
        <button class="px-4 py-2 border border-border rounded-lg text-sm font-medium text-text-secondary hover:bg-gray-50 transition-colors">
            Muat Lebih Banyak
        </button>
    </div>
</div>
@endsection
