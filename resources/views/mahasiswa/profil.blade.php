@extends('layouts.app')

@section('title', 'Profil Saya')
@section('page_title', 'Profil Saya')
@section('page_description', 'Kelola informasi profil dan pengaturan akun Anda.')

@php
    $breadcrumbs = [
        ['label' => 'Mahasiswa', 'url' => '#'],
        ['label' => 'Profil']
    ];
    $profile = $mahasiswa ?? auth()->user()->mahasiswa;
    $profileName = $profile?->nama ?? auth()->user()->name;
    $profileNim = $profile?->nim ?? '-';
    $profileProdi = $profile?->prodi?->nama ?? '-';
    $profileAngkatan = $profile?->angkatan ?? '-';
@endphp

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left Column: User Card -->
    <div class="lg:col-span-1 space-y-6">
        <div class="bg-surface border border-border rounded-xl shadow-sm overflow-hidden">
            <div class="h-24 bg-primary-blue"></div>
            <div class="px-6 pb-6 relative text-center">
                <div class="w-24 h-24 bg-white p-1 rounded-full absolute -top-12 left-1/2 -translate-x-1/2">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($profileName) }}&background=DBEAFE&color=2563EB&size=128" alt="Profile" class="w-full h-full rounded-full bg-gray-100">
                </div>
                <div class="mt-14">
                    <h2 class="text-xl font-bold text-primary-navy">{{ $profileName }}</h2>
                    <p class="text-text-secondary mt-1">Mahasiswa</p>
                    <p class="text-sm font-medium bg-gray-100 text-gray-700 inline-block px-3 py-1 rounded-full mt-3">NIM: {{ $profileNim }}</p>
                </div>
            </div>
        </div>

        <div class="bg-surface border border-border rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-primary-navy mb-4 border-b border-border pb-2">Informasi Akademik</h3>
            <ul class="space-y-4 text-sm">
                <li class="flex justify-between items-center">
                    <span class="text-text-secondary">Fakultas</span>
                    <span class="font-medium text-primary-navy">Fakultas Teknologi Informasi</span>
                </li>
                <li class="flex justify-between items-center">
                    <span class="text-text-secondary">Program Studi</span>
                    <span class="font-medium text-primary-navy">{{ $profileProdi }}</span>
                </li>
                <li class="flex justify-between items-center">
                    <span class="text-text-secondary">Angkatan</span>
                    <span class="font-medium text-primary-navy">{{ $profileAngkatan }}</span>
                </li>
                <li class="flex justify-between items-center">
                    <span class="text-text-secondary">Status Akademik</span>
                    <x-status-badge status="active" text="Aktif" />
                </li>
            </ul>
        </div>
    </div>

    <!-- Right Column: Edit Profile & Password -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Data Pribadi -->
        <div class="bg-surface border border-border rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-primary-navy mb-4 border-b border-border pb-2">Data Pribadi</h3>
            <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-form.input label="Nama Lengkap" name="nama" :value="$profileName" disabled />
                    <x-form.input label="NIM" name="nim" :value="$profileNim" disabled />
                    <x-form.input label="Email" name="email" type="email" :value="auth()->user()->email" />
                    <x-form.input label="Nomor Telepon" name="phone" :value="auth()->user()->phone ?? $profile?->phone ?? $profile?->telepon" />
                </div>
                <x-form.textarea label="Alamat Tempat Tinggal" name="alamat" rows="3">Jl. Mawar No. 123, Kota Bandung, Jawa Barat</x-form.textarea>

                <div class="flex justify-end pt-4">
                    <button type="submit" class="bg-primary-blue text-white px-6 py-2 rounded-lg font-medium hover:bg-blue-700 transition-colors">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        <!-- Ganti Password -->
        <div class="bg-surface border border-border rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-primary-navy mb-4 border-b border-border pb-2">Ganti Password</h3>
            <form action="{{ route('profile.password.update') }}" method="POST" class="space-y-4 max-w-md">
                @csrf
                <div x-data="{ show: false }" class="relative">
                    <x-form.input label="Password Saat Ini" name="current_password" ::type="show ? 'text' : 'password'" />
                    <button type="button" @click="show = !show" class="absolute right-3 top-9 text-gray-400 hover:text-gray-600 focus:outline-none">
                        <i data-lucide="eye" x-show="!show" class="w-5 h-5"></i>
                        <i data-lucide="eye-off" x-show="show" class="w-5 h-5" style="display: none;"></i>
                    </button>
                </div>

                <div x-data="{ show: false }" class="relative">
                    <x-form.input label="Password Baru" name="new_password" ::type="show ? 'text' : 'password'" />
                    <button type="button" @click="show = !show" class="absolute right-3 top-9 text-gray-400 hover:text-gray-600 focus:outline-none">
                        <i data-lucide="eye" x-show="!show" class="w-5 h-5"></i>
                        <i data-lucide="eye-off" x-show="show" class="w-5 h-5" style="display: none;"></i>
                    </button>
                </div>

                <div x-data="{ show: false }" class="relative">
                    <x-form.input label="Konfirmasi Password Baru" name="new_password_confirmation" ::type="show ? 'text' : 'password'" />
                    <button type="button" @click="show = !show" class="absolute right-3 top-9 text-gray-400 hover:text-gray-600 focus:outline-none">
                        <i data-lucide="eye" x-show="!show" class="w-5 h-5"></i>
                        <i data-lucide="eye-off" x-show="show" class="w-5 h-5" style="display: none;"></i>
                    </button>
                </div>

                <div class="pt-2">
                    <button type="submit" class="bg-surface border border-border text-primary-navy px-6 py-2 rounded-lg font-medium hover:bg-gray-50 transition-colors">
                        Update Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
