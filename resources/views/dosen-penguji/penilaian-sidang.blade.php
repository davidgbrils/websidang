@extends('layouts.app', ['role' => 'dosen_penguji'])

@section('title', 'Penilaian Sidang')
@section('page_title', 'Penilaian Sidang')

@php
    $selectedSidang = ($assignedSidangs ?? collect())->firstWhere('id', (int) request('sidang')) ?? ($assignedSidangs ?? collect())->first();
    $breadcrumbs = [
        ['label' => 'Dosen Penguji', 'url' => '#'],
        ['label' => 'Jadwal Menguji', 'url' => '/dosen-penguji/jadwal-menguji'],
        ['label' => 'Penilaian']
    ];
@endphp

@section('page_description', $selectedSidang ? $selectedSidang->mahasiswa->nama.' - '.$selectedSidang->mahasiswa->nim : 'Belum ada sidang')

@section('content')
@if(!$selectedSidang)
    <x-empty-state icon="file-text" title="Belum Ada Sidang" description="Anda belum ditugaskan pada jadwal sidang." />
@else
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-1 space-y-6">
        <div class="bg-surface border border-border rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-primary-navy mb-4 border-b border-border pb-2">Informasi Skripsi</h3>
            <div class="space-y-4">
                <div>
                    <p class="text-sm text-text-secondary">Judul</p>
                    <p class="text-sm font-medium text-primary-navy mt-1">{{ $selectedSidang->mahasiswa->judul_skripsi }}</p>
                </div>
                <div>
                    <p class="text-sm text-text-secondary">Jadwal</p>
                    <p class="text-sm font-medium text-primary-navy mt-1">{{ $selectedSidang->jadwal?->tanggal?->format('d M Y') }} {{ $selectedSidang->jadwal?->jam_mulai }}</p>
                </div>
                <div>
                    <p class="text-sm text-text-secondary">Pembimbing</p>
                    <p class="text-sm font-medium text-primary-navy mt-1">{{ $selectedSidang->mahasiswa->pembimbing?->nama ?? '-' }}</p>
                </div>
            </div>
        </div>

        <div class="bg-surface border border-border rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-primary-navy mb-4 border-b border-border pb-2">Catatan</h3>
            <p class="text-sm text-text-secondary">Dosen hanya mengisi komponen nilai dan revisi. Rata-rata/grade final hanya muncul di admin.</p>
        </div>
    </div>

    <div class="lg:col-span-2">
        <div class="bg-surface border border-border rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-primary-navy mb-6">Formulir Penilaian</h3>
            <form action="{{ route('dosen-penguji.sidang.nilai.submit', $selectedSidang) }}" method="POST" class="space-y-6">
                @csrf
                <div class="space-y-2">
                    <div class="flex justify-between items-center">
                        <label class="text-sm font-medium text-primary-navy">Presentasi</label>
                        <input name="komponen[presentasi]" type="number" min="0" max="100" required class="w-24 px-3 py-1.5 border border-border rounded-lg text-sm text-center focus:outline-none focus:border-primary-blue">
                    </div>
                </div>
                <hr class="border-border">
                <div class="space-y-2">
                    <div class="flex justify-between items-center">
                        <label class="text-sm font-medium text-primary-navy">Penguasaan Materi</label>
                        <input name="komponen[penguasaan_materi]" type="number" min="0" max="100" required class="w-24 px-3 py-1.5 border border-border rounded-lg text-sm text-center focus:outline-none focus:border-primary-blue">
                    </div>
                </div>
                <hr class="border-border">
                <div class="space-y-2">
                    <div class="flex justify-between items-center">
                        <label class="text-sm font-medium text-primary-navy">Kualitas Laporan</label>
                        <input name="komponen[kualitas_laporan]" type="number" min="0" max="100" required class="w-24 px-3 py-1.5 border border-border rounded-lg text-sm text-center focus:outline-none focus:border-primary-blue">
                    </div>
                </div>
                <x-form.textarea label="Catatan Nilai" name="catatan" rows="3" placeholder="Catatan penilaian..." />
                <div class="flex justify-end pt-4 border-t border-border">
                    <button type="submit" class="bg-primary-blue text-white px-6 py-2 rounded-lg font-medium hover:bg-blue-700 transition-colors">
                        Submit Nilai
                    </button>
                </div>
            </form>

            <form action="{{ route('dosen-penguji.sidang.revisi.submit', $selectedSidang) }}" method="POST" class="space-y-4 mt-8 pt-6 border-t border-border">
                @csrf
                <x-form.textarea label="Daftar Revisi" name="catatan_revisi" rows="4" placeholder="Tuliskan revisi yang harus dikerjakan mahasiswa..." required />
                <div class="flex justify-end">
                    <button type="submit" class="border border-border text-primary-navy px-6 py-2 rounded-lg font-medium hover:bg-gray-50 transition-colors">
                        Submit Revisi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
