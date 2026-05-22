@extends('layouts.app', ['role' => 'kaprodi'])

@section('title', 'Notifikasi')
@section('page_title', 'Notifikasi')
@section('page_description', 'Pemberitahuan aktivitas penting program studi.')

@php
    $breadcrumbs = [
        ['label' => 'Kaprodi', 'url' => '#'],
        ['label' => 'Notifikasi']
    ];
@endphp

@section('page_actions')
    <button class="text-sm font-medium text-primary-blue hover:underline">Tandai Semua Dibaca</button>
@endsection

@section('content')
<div class="bg-surface border border-border rounded-xl shadow-sm overflow-hidden max-w-4xl">
    <div class="divide-y divide-border">
        <x-notification-item title="Laporan Sidang Bulanan Tersedia" time="2 hari yang lalu" isNew="true" type="info">
            Laporan pelaksanaan sidang dan kelulusan mahasiswa untuk bulan September 2026 telah tersedia untuk diunduh.
        </x-notification-item>
        <x-notification-item title="Peringatan Beban Dosen" time="3 hari yang lalu" type="warning">
            Beban menguji Dr. Alan Turing melebihi batas standar program studi minggu ini.
        </x-notification-item>
    </div>
</div>
@endsection
