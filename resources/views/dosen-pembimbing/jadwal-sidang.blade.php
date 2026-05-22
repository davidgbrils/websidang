@extends('layouts.app', ['role' => 'dosen_pembimbing'])

@section('title', 'Jadwal Mendampingi Sidang')
@section('page_title', 'Jadwal Sidang')
@section('page_description', 'Jadwal sidang mahasiswa bimbingan Anda.')

@php
    $breadcrumbs = [
        ['label' => 'Dosen Pembimbing', 'url' => '#'],
        ['label' => 'Jadwal Sidang']
    ];
@endphp

@section('content')
<div class="bg-surface border border-border rounded-xl shadow-sm overflow-hidden">
    <div class="p-4 border-b border-border bg-gray-50/50 flex justify-between items-center">
        <h3 class="font-semibold text-primary-navy">Jadwal Mendampingi</h3>
    </div>

    <x-data-table :headers="['Mahasiswa', 'Waktu & Ruang', 'Tim Penilai', 'Status', 'Aksi']">
        @forelse(($assignedSidangs ?? collect()) as $sidang)
            <tr>
                <td class="px-6 py-4">
                    <p class="font-medium text-primary-navy">{{ $sidang->mahasiswa?->nama ?? '-' }}</p>
                    <p class="text-xs text-text-secondary">{{ $sidang->mahasiswa?->nim ?? '-' }}</p>
                </td>
                <td class="px-6 py-4">
                    <p class="font-medium text-primary-navy">
                        {{ $sidang->jadwal?->tanggal ? \Illuminate\Support\Carbon::parse($sidang->jadwal->tanggal)->format('d M Y') : 'Belum dijadwalkan' }}
                    </p>
                    <p class="text-xs text-text-secondary">
                        {{ $sidang->jadwal?->jam_mulai ?? '-' }} - {{ $sidang->jadwal?->jam_selesai ?? '-' }} · {{ $sidang->jadwal?->ruang ?? '-' }}
                    </p>
                </td>
                <td class="px-6 py-4">
                    @foreach($sidang->penilai as $penilai)
                        <p class="text-xs">
                            <span class="font-medium">{{ ucfirst($penilai->pivot->role ?? '-') }}:</span>
                            {{ $penilai->nama }}
                        </p>
                    @endforeach
                </td>
                <td class="px-6 py-4">
                    <x-status-badge :status="$sidang->jadwal?->status ?? $sidang->status" :text="ucfirst($sidang->jadwal?->status ?? $sidang->status)" />
                </td>
                <td class="px-6 py-4">
                    <a href="{{ route('dosen-pembimbing.penilaian-sidang', ['sidang' => $sidang->id]) }}" class="bg-primary-blue text-white px-3 py-1.5 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                        Penilaian
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="px-6 py-10 text-center text-sm text-text-secondary">
                    Belum ada jadwal sidang pembimbing yang terhubung ke akun ini.
                </td>
            </tr>
        @endforelse
    </x-data-table>
</div>
@endsection
