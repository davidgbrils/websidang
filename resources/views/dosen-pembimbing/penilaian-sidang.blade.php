@extends('layouts.app', ['role' => 'dosen_pembimbing'])

@section('title', 'Penilaian Sidang Pembimbing')
@section('page_title', 'Penilaian Sidang')
@section('page_description', 'Input nilai dan revisi sebagai pembimbing.')

@php
    $breadcrumbs = [
        ['label' => 'Dosen Pembimbing', 'url' => '#'],
        ['label' => 'Jadwal Sidang', 'url' => route('dosen-pembimbing.jadwal-sidang')],
        ['label' => 'Penilaian']
    ];

    $sidang = ($assignedSidangs ?? collect())->firstWhere('id', (int) request('sidang')) ?? ($assignedSidangs ?? collect())->first();
    $nilai = $sidang?->nilai?->firstWhere('dosen_id', auth()->user()->dosen?->id);
    $revisi = $sidang?->revisi?->firstWhere('dosen_id', auth()->user()->dosen?->id);
@endphp

@section('content')
@if($sidang)
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-1 space-y-6">
        <div class="bg-surface border border-border rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-primary-navy mb-4 border-b border-border pb-2">Informasi Skripsi</h3>
            <div class="space-y-4">
                <div>
                    <p class="text-sm text-text-secondary">Mahasiswa</p>
                    <p class="text-sm font-medium text-primary-navy mt-1">{{ $sidang->mahasiswa?->nama ?? '-' }}</p>
                    <p class="text-xs text-text-secondary">{{ $sidang->mahasiswa?->nim ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-text-secondary">Judul</p>
                    <p class="text-sm font-medium text-primary-navy mt-1">{{ $sidang->mahasiswa?->judul_skripsi ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-text-secondary">Jadwal</p>
                    <p class="text-sm font-medium text-primary-navy mt-1">
                        {{ $sidang->jadwal?->tanggal ? \Illuminate\Support\Carbon::parse($sidang->jadwal->tanggal)->format('d M Y') : '-' }}
                    </p>
                    <p class="text-xs text-text-secondary">{{ $sidang->jadwal?->jam_mulai ?? '-' }} - {{ $sidang->jadwal?->jam_selesai ?? '-' }}</p>
                </div>
            </div>
        </div>

        <div class="bg-surface border border-border rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-primary-navy mb-4 border-b border-border pb-2">Status Input</h3>
            <div class="space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="text-text-secondary">Nilai</span>
                    <x-status-badge :status="$nilai?->status ?? 'draft'" :text="ucfirst($nilai?->status ?? 'Belum Ada')" />
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-text-secondary">Revisi</span>
                    <x-status-badge :status="$revisi?->status ?? 'draft'" :text="ucfirst($revisi?->status ?? 'Belum Ada')" />
                </div>
            </div>
        </div>
    </div>

    <div class="lg:col-span-2 space-y-6">
        <div class="bg-surface border border-border rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-primary-navy mb-6">Formulir Nilai Pembimbing</h3>

            <form action="{{ route('dosen-pembimbing.sidang.nilai.submit', $sidang) }}" method="POST" class="space-y-6">
                @csrf
                <div class="space-y-2">
                    <div class="flex justify-between items-center gap-4">
                        <label class="text-sm font-medium text-primary-navy">Presentasi</label>
                        <input name="komponen[presentasi]" value="{{ old('komponen.presentasi', $nilai?->komponen['presentasi'] ?? '') }}" type="number" min="0" max="100" required class="w-24 px-3 py-1.5 border border-border rounded-lg text-sm text-center focus:outline-none focus:border-primary-blue">
                    </div>
                </div>

                <hr class="border-border">

                <div class="space-y-2">
                    <div class="flex justify-between items-center gap-4">
                        <label class="text-sm font-medium text-primary-navy">Penguasaan Materi</label>
                        <input name="komponen[penguasaan_materi]" value="{{ old('komponen.penguasaan_materi', $nilai?->komponen['penguasaan_materi'] ?? '') }}" type="number" min="0" max="100" required class="w-24 px-3 py-1.5 border border-border rounded-lg text-sm text-center focus:outline-none focus:border-primary-blue">
                    </div>
                </div>

                <hr class="border-border">

                <div class="space-y-2">
                    <div class="flex justify-between items-center gap-4">
                        <label class="text-sm font-medium text-primary-navy">Kualitas Laporan</label>
                        <input name="komponen[kualitas_laporan]" value="{{ old('komponen.kualitas_laporan', $nilai?->komponen['kualitas_laporan'] ?? '') }}" type="number" min="0" max="100" required class="w-24 px-3 py-1.5 border border-border rounded-lg text-sm text-center focus:outline-none focus:border-primary-blue">
                    </div>
                </div>

                <x-form.textarea label="Catatan Tambahan" name="catatan" rows="4">{{ old('catatan', $nilai?->catatan) }}</x-form.textarea>

                <div class="flex justify-end pt-4 border-t border-border">
                    <button type="submit" class="bg-primary-blue text-white px-6 py-2 rounded-lg font-medium hover:bg-blue-700 transition-colors">
                        Submit Nilai
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-surface border border-border rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-primary-navy mb-6">Formulir Revisi Pembimbing</h3>

            <form action="{{ route('dosen-pembimbing.sidang.revisi.submit', $sidang) }}" method="POST" class="space-y-4">
                @csrf
                <x-form.textarea label="Daftar Revisi" name="catatan_revisi" rows="5" required>{{ old('catatan_revisi', $revisi?->catatan_revisi ?? $revisi?->daftar_revisi) }}</x-form.textarea>

                <div class="flex justify-end pt-4 border-t border-border">
                    <button type="submit" class="bg-primary-blue text-white px-6 py-2 rounded-lg font-medium hover:bg-blue-700 transition-colors">
                        Submit Revisi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@else
    <div class="bg-surface border border-border rounded-xl shadow-sm p-10 text-center">
        <h3 class="font-semibold text-primary-navy">Belum ada sidang untuk dinilai</h3>
        <p class="text-sm text-text-secondary mt-2">Jadwal akan muncul setelah admin publish sidang yang melibatkan akun pembimbing ini.</p>
    </div>
@endif
@endsection
