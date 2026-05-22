@extends('layouts.app', ['role' => 'kaprodi'])

@section('title', 'Kinerja Dosen')
@section('page_title', 'Kinerja Dosen')
@section('page_description', 'Monitoring beban kerja dan kinerja dosen dalam membimbing dan menguji.')

@php
    $breadcrumbs = [
        ['label' => 'Kaprodi', 'url' => '#'],
        ['label' => 'Kinerja Dosen']
    ];
@endphp

@section('content')
<div class="bg-surface border border-border rounded-xl shadow-sm overflow-hidden">
    <div class="p-4 border-b border-border bg-gray-50/50 flex flex-wrap justify-between items-center gap-4">
        <div class="flex gap-2 w-full sm:w-auto">
            <x-form.select name="periode" class="min-w-[150px]">
                <option value="2026-1" selected>Ganjil 2026/2027</option>
            </x-form.select>
        </div>
        <div class="relative w-full sm:w-64">
            <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-text-secondary"></i>
            <input type="text" placeholder="Cari dosen..." class="w-full pl-9 pr-4 py-2 border border-border rounded-lg text-sm focus:outline-none focus:border-primary-blue">
        </div>
    </div>

    <x-data-table :headers="['Nama Dosen', 'Sebagai Pembimbing', 'Sebagai Ketua Penguji', 'Sebagai Anggota', 'Status Beban']">
        <tr>
            <td class="px-6 py-4 font-medium text-primary-navy">Dr. Alan Turing, M.Kom.</td>
            <td class="px-6 py-4 text-center">8 Mhs</td>
            <td class="px-6 py-4 text-center">12 Sidang</td>
            <td class="px-6 py-4 text-center">15 Sidang</td>
            <td class="px-6 py-4">
                <span class="inline-flex items-center gap-1 text-xs font-medium text-warning bg-yellow-50 px-2 py-1 rounded">
                    Tinggi
                </span>
            </td>
        </tr>
        <tr>
            <td class="px-6 py-4 font-medium text-primary-navy">Grace Hopper, Ph.D.</td>
            <td class="px-6 py-4 text-center">4 Mhs</td>
            <td class="px-6 py-4 text-center">5 Sidang</td>
            <td class="px-6 py-4 text-center">8 Sidang</td>
            <td class="px-6 py-4">
                <span class="inline-flex items-center gap-1 text-xs font-medium text-success bg-green-50 px-2 py-1 rounded">
                    Normal
                </span>
            </td>
        </tr>
    </x-data-table>
</div>
@endsection
