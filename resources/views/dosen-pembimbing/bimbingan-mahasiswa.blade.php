@extends('layouts.app', ['role' => 'dosen_pembimbing'])

@section('title', 'Bimbingan Mahasiswa')
@section('page_title', 'Bimbingan Mahasiswa')
@section('page_description', 'Kelola daftar mahasiswa bimbingan Anda.')

@php
    $breadcrumbs = [
        ['label' => 'Dosen Pembimbing', 'url' => '#'],
        ['label' => 'Bimbingan Mahasiswa']
    ];
    $bimbingan = auth()->user()->dosen?->bimbingan()->with('prodi')->get() ?? collect();
@endphp

@section('content')
<div class="bg-surface border border-border rounded-xl shadow-sm overflow-hidden">
    <div class="p-4 border-b border-border bg-gray-50/50 flex justify-between items-center flex-wrap gap-4">
        <div class="relative flex-1 max-w-md">
            <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-text-secondary"></i>
            <input type="text" placeholder="Cari mahasiswa bimbingan..." class="w-full pl-9 pr-4 py-2 border border-border rounded-lg text-sm focus:outline-none focus:border-primary-blue">
        </div>
        <x-form.select name="status">
            <option value="all">Semua Status</option>
            <option value="active" selected>Aktif Bimbingan</option>
            <option value="pending">Menunggu Sidang</option>
            <option value="done">Selesai</option>
        </x-form.select>
    </div>

    <x-data-table :headers="['Mahasiswa', 'Judul Skripsi', 'Progress', 'Log Bimbingan', 'Aksi']">
        @forelse($bimbingan as $item)
        <tr>
            <td class="px-6 py-4">
                <p class="font-medium text-primary-navy">{{ $item->nama }}</p>
                <p class="text-xs text-text-secondary">{{ $item->nim }} - {{ $item->prodi?->kode ?? '-' }}</p>
            </td>
            <td class="px-6 py-4 max-w-xs truncate" title="{{ $item->judul_skripsi }}">
                {{ $item->judul_skripsi ?? '-' }}
            </td>
            <td class="px-6 py-4 text-center">
                <span class="text-sm font-medium">75%</span>
                <p class="text-[10px] text-text-secondary mt-0.5">Bab 4</p>
            </td>
            <td class="px-6 py-4 text-center">
                <span class="text-sm">12 Kali</span>
            </td>
            <td class="px-6 py-4">
                <button class="border border-border text-text-secondary px-3 py-1.5 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors">
                    Detail Bimbingan
                </button>
            </td>
        </tr>
        @empty
            <tr>
                <td colspan="5" class="px-6 py-10 text-center text-text-secondary">Belum ada mahasiswa bimbingan.</td>
            </tr>
        @endforelse
    </x-data-table>
</div>
@endsection
