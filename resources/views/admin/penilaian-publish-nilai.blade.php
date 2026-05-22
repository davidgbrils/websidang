@extends('layouts.app', ['role' => 'admin'])

@section('title', 'Publish Nilai')
@section('page_title', 'Publish Nilai')
@section('page_description', 'Verifikasi dan publikasikan nilai sidang mahasiswa.')

@php
    $breadcrumbs = [
        ['label' => 'Admin', 'url' => '#'],
        ['label' => 'Publish Nilai']
    ];
@endphp

@section('content')
<x-data-table :headers="['Mahasiswa', 'Nilai Masuk', 'Rata-rata Draft', 'Status Publish', 'Aksi']">
    @forelse($sidangs ?? collect() as $sidang)
        @php
            $nilai = $sidang->nilai;
            $avg = $nilai->count() ? round($nilai->avg(fn ($item) => collect($item->komponen)->avg()), 2) : null;
        @endphp
        <tr>
            <td class="px-6 py-4">
                <p class="font-medium text-primary-navy">{{ $sidang->mahasiswa->nama }}</p>
                <p class="text-xs text-text-secondary">{{ $sidang->mahasiswa->prodi?->nama ?? '-' }}</p>
            </td>
            <td class="px-6 py-4">
                <span class="{{ $nilai->count() >= 3 ? 'text-success' : 'text-warning' }} font-medium">{{ $nilai->count() }}/3 penilai</span>
            </td>
            <td class="px-6 py-4 bg-gray-50 font-bold text-primary-navy">{{ $avg ?? '-' }}</td>
            <td class="px-6 py-4"><x-status-badge :status="$sidang->nilaiPublish?->status_publish ?? 'draft'" /></td>
            <td class="px-6 py-4">
                <form method="POST" action="{{ route('admin.sidang.nilai.publish', $sidang) }}">
                    @csrf
                    <button class="bg-primary-blue text-white px-3 py-1.5 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors" @disabled($nilai->count() < 3)>
                        Publish
                    </button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5" class="px-6 py-10 text-center text-text-secondary">Belum ada sidang.</td>
        </tr>
    @endforelse
</x-data-table>
@endsection
