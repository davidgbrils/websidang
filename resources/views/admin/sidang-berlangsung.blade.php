@extends('layouts.app', ['role' => 'admin'])

@section('title', 'Sidang Berlangsung')
@section('page_title', 'Sidang Berlangsung')
@section('page_description', 'Monitoring status pelaksanaan sidang.')

@php
    $breadcrumbs = [
        ['label' => 'Admin', 'url' => '#'],
        ['label' => 'Sidang Berlangsung']
    ];
@endphp

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <x-stat-card title="Total Sidang" :value="($sidangs ?? collect())->count()" icon="calendar" color="primary-blue" />
        <x-stat-card title="Sedang Berlangsung" :value="($sidangs ?? collect())->where('status', 'ongoing')->count()" icon="play-circle" color="warning" />
        <x-stat-card title="Finalized" :value="($sidangs ?? collect())->where('status', 'finalized')->count()" icon="check-circle" color="success" />
    </div>

    <x-data-table :headers="['Waktu & Ruang', 'Mahasiswa', 'Status Nilai', 'Status Sidang', 'Aksi']">
        @forelse($sidangs ?? collect() as $sidang)
            <tr>
                <td class="px-6 py-4">
                    <p class="font-medium text-primary-navy">{{ $sidang->jadwal?->jam_mulai ?? '-' }} - {{ $sidang->jadwal?->jam_selesai ?? '-' }}</p>
                    <p class="text-xs text-text-secondary mt-1">{{ $sidang->jadwal?->ruang ?? '-' }}</p>
                </td>
                <td class="px-6 py-4">
                    <p class="font-medium text-primary-navy">{{ $sidang->mahasiswa->nama }}</p>
                    <p class="text-xs text-text-secondary mt-1">{{ $sidang->mahasiswa->prodi?->nama ?? '-' }}</p>
                </td>
                <td class="px-6 py-4">
                    <p class="text-xs font-medium {{ $sidang->nilai->count() >= 3 ? 'text-success' : 'text-warning' }}">{{ $sidang->nilai->count() }}/3 Terkumpul</p>
                </td>
                <td class="px-6 py-4"><x-status-badge :status="$sidang->status" /></td>
                <td class="px-6 py-4">
                    <div class="flex flex-wrap gap-2">
                        @foreach(['ongoing' => 'Mulai', 'clear' => 'Clear', 'finalized' => 'Finalize'] as $status => $label)
                            <form method="POST" action="{{ route('admin.sidang.status', $sidang) }}">
                                @csrf
                                <input type="hidden" name="status" value="{{ $status }}">
                                @if($status === 'finalized')
                                    <input type="hidden" name="override" value="1">
                                @endif
                                <button class="border border-border px-3 py-1.5 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors">
                                    {{ $label }}
                                </button>
                            </form>
                        @endforeach
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="px-6 py-10 text-center text-text-secondary">Belum ada sidang.</td>
            </tr>
        @endforelse
    </x-data-table>
</div>
@endsection
