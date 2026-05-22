@extends('layouts.app', ['role' => 'dosen_penguji'])

@section('title', 'Notifikasi')
@section('page_title', 'Notifikasi')
@section('page_description', 'Pemberitahuan aktivitas terkait tugas pengujian Anda.')

@php
    $breadcrumbs = [
        ['label' => 'Dosen Penguji', 'url' => '#'],
        ['label' => 'Notifikasi']
    ];
@endphp

@section('page_actions')
    <button class="text-sm font-medium text-primary-blue hover:underline">Tandai Semua Dibaca</button>
@endsection

@section('content')
<div class="bg-surface border border-border rounded-xl shadow-sm overflow-hidden max-w-4xl">
    <div class="divide-y divide-border">
        <x-notification-item title="Revisi Final Diunggah" time="2 jam yang lalu" isNew="true" type="info">
            Mahasiswa Siti Aminah telah mengunggah dokumen revisi final. Silakan review dan berikan persetujuan.
        </x-notification-item>
        <x-notification-item title="Jadwal Sidang Baru" time="Kemarin, 14:00" isNew="true" type="success">
            Anda ditugaskan sebagai Ketua Penguji untuk sidang mahasiswa Budi Santoso pada 20 Okt 2026.
        </x-notification-item>
        <x-notification-item title="Pengingat Input Nilai" time="Kemarin, 08:00" type="warning">
            Anda belum melakukan input nilai untuk sidang mahasiswa Ahmad Faisal (sidang tanggal 15 Okt 2026).
        </x-notification-item>
    </div>
    
    <div class="p-4 flex justify-center border-t border-border">
        <button class="px-4 py-2 border border-border rounded-lg text-sm font-medium text-text-secondary hover:bg-gray-50 transition-colors">
            Muat Lebih Banyak
        </button>
    </div>
</div>
@endsection
