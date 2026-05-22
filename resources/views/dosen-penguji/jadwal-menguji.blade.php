@extends('layouts.app', ['role' => 'dosen_penguji'])

@section('title', 'Jadwal Menguji')
@section('page_title', 'Jadwal Menguji')
@section('page_description', 'Daftar jadwal sidang dimana Anda ditugaskan sebagai penguji.')

@php
    $breadcrumbs = [
        ['label' => 'Dosen Penguji', 'url' => '#'],
        ['label' => 'Jadwal Menguji']
    ];
@endphp

@section('content')
<div class="bg-surface border border-border rounded-xl shadow-sm overflow-hidden">
    <x-data-table :headers="['Mahasiswa', 'Waktu & Ruang', 'Peran', 'Status', 'Aksi']">
        @forelse($assignedSidangs ?? collect() as $sidang)
            @php
                $rolePenilai = $sidang->penilai->firstWhere('id', auth()->user()->dosen?->id)?->pivot?->role;
            @endphp
            <tr>
                <td class="px-6 py-4">
                    <p class="font-medium text-primary-navy">{{ $sidang->mahasiswa->nama }}</p>
                    <p class="text-xs text-text-secondary">{{ $sidang->mahasiswa->nim }} - {{ $sidang->mahasiswa->prodi?->kode ?? '-' }}</p>
                </td>
                <td class="px-6 py-4">
                    <p class="font-medium text-primary-navy">{{ $sidang->jadwal?->tanggal?->format('d M Y') ?? '-' }}, {{ $sidang->jadwal?->jam_mulai ?? '-' }}</p>
                    <p class="text-xs text-text-secondary">{{ $sidang->jadwal?->ruang ?? '-' }}</p>
                </td>
                <td class="px-6 py-4">
                    <span class="text-xs font-medium text-primary-blue bg-blue-100 px-2 py-1 rounded">{{ $rolePenilai ?? 'penilai' }}</span>
                </td>
                <td class="px-6 py-4"><x-status-badge :status="$sidang->jadwal?->status ?? $sidang->status" /></td>
                <td class="px-6 py-4">
                    <a href="/dosen-penguji/penilaian-sidang?sidang={{ $sidang->id }}" class="bg-primary-blue text-white px-3 py-1.5 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                        Nilai
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="px-6 py-10 text-center text-text-secondary">Belum ada jadwal menguji.</td>
            </tr>
        @endforelse
    </x-data-table>
</div>
@endsection
