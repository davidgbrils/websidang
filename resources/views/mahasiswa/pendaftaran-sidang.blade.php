@extends('layouts.app')

@section('title', 'Pendaftaran Sidang')
@section('page_title', 'Pendaftaran Sidang')
@section('page_description', 'Lengkapi data dan berkas untuk mendaftar sidang skripsi.')

@php
    $breadcrumbs = [
        ['label' => 'Mahasiswa', 'url' => '#'],
        ['label' => 'Pendaftaran Sidang']
    ];
    $profile = $mahasiswa ?? auth()->user()->mahasiswa;
@endphp

@section('content')
<div class="bg-surface border border-border rounded-xl shadow-sm p-6">
    <!-- Stepper -->
    <x-stepper :steps="[
        ['label' => 'Data Diri'],
        ['label' => 'Data Skripsi'],
        ['label' => 'Upload Berkas'],
        ['label' => 'Review & Submit']
    ]" currentStep="1" />

    <div class="mt-12 max-w-3xl mx-auto">
        <h3 class="text-lg font-semibold text-primary-navy mb-4 border-b border-border pb-2">Data Pendaftaran</h3>
        
        <form action="{{ route('mahasiswa.pendaftaran-sidang.submit') }}" method="POST" class="space-y-4">
            @csrf
            <x-form.input label="Nama Lengkap" name="nama" :value="$profile?->nama ?? auth()->user()->name" disabled />
            <x-form.input label="NIM" name="nim" :value="$profile?->nim ?? '-'" disabled />
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-form.select label="Program Studi" name="prodi" required>
                    <option value="{{ $profile?->prodi_id }}">{{ $profile?->prodi?->nama ?? 'Belum ada prodi' }}</option>
                </x-form.select>
                
                <x-form.input label="Nomor Telepon" name="phone" :value="auth()->user()->phone ?? $profile?->phone ?? $profile?->telepon" required />
            </div>

            <x-form.input label="Judul Skripsi" name="judul_skripsi" :value="old('judul_skripsi', $pendaftaran?->judul_skripsi ?? $profile?->judul_skripsi)" required />
            <x-form.textarea label="Abstrak / Catatan Singkat" name="abstrak" rows="4">{{ old('abstrak', $pendaftaran?->abstrak) }}</x-form.textarea>
            <x-form.input label="Preferensi Jadwal" name="preferensi_jadwal" :value="old('preferensi_jadwal', $pendaftaran?->preferensi_jadwal)" helper="Opsional, misalnya pagi/siang atau tanggal tertentu." />

            <div class="flex justify-end pt-4 border-t border-border mt-8">
                <button type="submit" class="bg-primary-blue text-white px-6 py-2 rounded-lg font-medium hover:bg-blue-700 transition-colors">
                    Submit Pendaftaran
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
