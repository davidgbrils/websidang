@extends('layouts.app', ['role' => 'admin'])

@section('title', 'Rekap Honor Dosen')
@section('page_title', 'Rekap Honor Dosen')
@section('page_description', 'Kelola dan rekapitulasi honor dosen penguji dan pembimbing.')

@php
    $breadcrumbs = [
        ['label' => 'Admin', 'url' => '#'],
        ['label' => 'Rekap Honor']
    ];
@endphp

@section('page_actions')
    <div class="flex items-center gap-2">
        <select class="border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-primary-blue bg-white">
            <option>Oktober 2026</option>
            <option>September 2026</option>
        </select>
        <button class="flex items-center gap-2 bg-primary-blue text-white px-4 py-2 rounded-lg font-medium hover:bg-blue-700 transition-colors">
            <i data-lucide="download" class="w-4 h-4"></i>
            <span>Export Excel</span>
        </button>
    </div>
@endsection

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <x-stat-card title="Total Honor Bulan Ini" value="Rp 12.500.000" icon="dollar-sign" color="success" />
    <x-stat-card title="Total Sidang" value="45" icon="calendar" color="primary-blue" />
    <x-stat-card title="Dosen Terlibat" value="28" icon="users" color="warning" />
</div>

<x-data-table :headers="['Nama Dosen', 'Sebagai Ketua', 'Sebagai Anggota', 'Sebagai Pembimbing', 'Total Honor', 'Status', 'Aksi']">
    <tr>
        <td class="px-6 py-4">
            <p class="font-medium text-primary-navy">Dr. Alan Turing, M.Kom.</p>
            <p class="text-xs text-text-secondary">NIDN: 0123456789</p>
        </td>
        <td class="px-6 py-4 text-center">4</td>
        <td class="px-6 py-4 text-center">2</td>
        <td class="px-6 py-4 text-center">3</td>
        <td class="px-6 py-4 font-medium text-primary-navy">Rp 1.450.000</td>
        <td class="px-6 py-4"><x-status-badge status="paid" text="Terbayar" /></td>
        <td class="px-6 py-4">
            <button class="border border-border text-text-secondary px-3 py-1.5 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors">
                Detail
            </button>
        </td>
    </tr>
    <tr>
        <td class="px-6 py-4">
            <p class="font-medium text-primary-navy">Grace Hopper, Ph.D.</p>
            <p class="text-xs text-text-secondary">NIDN: 0123456790</p>
        </td>
        <td class="px-6 py-4 text-center">2</td>
        <td class="px-6 py-4 text-center">5</td>
        <td class="px-6 py-4 text-center">1</td>
        <td class="px-6 py-4 font-medium text-primary-navy">Rp 1.200.000</td>
        <td class="px-6 py-4"><x-status-badge status="pending" text="Belum Dibayar" /></td>
        <td class="px-6 py-4">
            <button class="border border-border text-text-secondary px-3 py-1.5 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors">
                Detail
            </button>
        </td>
    </tr>
</x-data-table>
@endsection
