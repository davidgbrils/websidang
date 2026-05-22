@extends('layouts.app', ['role' => 'staff'])

@section('title', 'Notifikasi')
@section('page_title', 'Notifikasi')
@section('page_description', 'Pemberitahuan aktivitas persiapan ruangan sidang.')

@php
    $breadcrumbs = [
        ['label' => 'Staff', 'url' => '#'],
        ['label' => 'Notifikasi']
    ];
@endphp

@section('page_actions')
    <button class="text-sm font-medium text-primary-blue hover:underline">Tandai Semua Dibaca</button>
@endsection

@section('content')
<div class="bg-surface border border-border rounded-xl shadow-sm overflow-hidden max-w-4xl">
    <div class="divide-y divide-border">
        <x-notification-item title="Perubahan Jadwal Sidang" time="1 jam yang lalu" isNew="true" type="warning">
            Sidang mahasiswa Budi Santoso dipindahkan dari Ruang 101 ke Ruang 103. Mohon persiapkan Ruang 103.
        </x-notification-item>
        <x-notification-item title="Jadwal Sidang Baru" time="Kemarin, 14:00" type="info">
            Terdapat 5 jadwal sidang baru untuk tanggal 20 Okt 2026. Silakan cek halaman Persiapan Ruangan.
        </x-notification-item>
    </div>
</div>
@endsection
