@extends('layouts.app', ['role' => 'kaprodi'])

@section('title', 'Monitoring Sidang')
@section('page_title', 'Monitoring Sidang')
@section('page_description', 'Pantau seluruh jadwal dan pelaksanaan sidang skripsi.')

@php
    $breadcrumbs = [
        ['label' => 'Kaprodi', 'url' => '#'],
        ['label' => 'Monitoring Sidang']
    ];
@endphp

@section('content')
<div class="bg-surface border border-border rounded-xl shadow-sm overflow-hidden">
    <div class="p-4 border-b border-border bg-gray-50/50 flex flex-wrap justify-between items-center gap-4">
        <div class="flex gap-2 w-full sm:w-auto">
            <x-form.select name="periode" class="min-w-[150px]">
                <option value="hari-ini" selected>Hari Ini</option>
                <option value="minggu-ini">Minggu Ini</option>
                <option value="bulan-ini">Bulan Ini</option>
            </x-form.select>
        </div>
        <div class="relative w-full sm:w-64">
            <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-text-secondary"></i>
            <input type="text" placeholder="Cari mahasiswa/dosen..." class="w-full pl-9 pr-4 py-2 border border-border rounded-lg text-sm focus:outline-none focus:border-primary-blue">
        </div>
    </div>

    <x-data-table :headers="['Waktu & Ruang', 'Mahasiswa', 'Tim Penguji', 'Status', 'Detail']">
        <tr>
            <td class="px-6 py-4">
                <p class="font-medium text-primary-navy">09:00 - 11:00</p>
                <p class="text-xs text-text-secondary">Ruang 101</p>
            </td>
            <td class="px-6 py-4">
                <p class="font-medium text-primary-navy">Budi Santoso</p>
                <p class="text-xs text-text-secondary">SI</p>
            </td>
            <td class="px-6 py-4">
                <p class="text-xs"><span class="font-medium">Ketua:</span> Dr. Alan Turing</p>
                <p class="text-xs"><span class="font-medium">Anggota:</span> Grace Hopper, Ph.D.</p>
            </td>
            <td class="px-6 py-4"><x-status-badge status="active" text="Berlangsung" /></td>
            <td class="px-6 py-4">
                <button class="border border-border text-text-secondary px-3 py-1.5 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors">
                    Lihat Berita Acara
                </button>
            </td>
        </tr>
    </x-data-table>
</div>
@endsection
