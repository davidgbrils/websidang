@extends('layouts.app', ['role' => 'dosen_pembimbing'])

@section('title', 'Notifikasi')
@section('page_title', 'Notifikasi')
@section('page_description', 'Pemberitahuan aktivitas mahasiswa bimbingan Anda.')

@php
    $breadcrumbs = [
        ['label' => 'Dosen Pembimbing', 'url' => '#'],
        ['label' => 'Notifikasi']
    ];
@endphp

@section('page_actions')
    <button class="text-sm font-medium text-primary-blue hover:underline">Tandai Semua Dibaca</button>
@endsection

@section('content')
<div class="bg-surface border border-border rounded-xl shadow-sm overflow-hidden max-w-4xl">
    <div class="divide-y divide-border">
        <x-notification-item title="Permohonan Persetujuan Sidang" time="2 jam yang lalu" isNew="true" type="info">
            Mahasiswa Budi Santoso mengajukan permohonan persetujuan pendaftaran sidang skripsi.
        </x-notification-item>
        <x-notification-item title="Jadwal Sidang Baru" time="Kemarin, 14:00" type="success">
            Jadwal sidang mahasiswa Budi Santoso telah ditetapkan pada 20 Okt 2026. Anda ditugaskan sebagai dosen pendamping.
        </x-notification-item>
    </div>
</div>
@endsection
