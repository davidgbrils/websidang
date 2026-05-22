@extends('layouts.auth')

@section('title', 'Daftar Akun Mahasiswa')
@section('auth_subtitle', 'Lengkapi formulir di bawah ini untuk mendaftar')

@section('content')
<form action="{{ route('register-mahasiswa.store') }}" method="POST" class="space-y-4">
    @csrf
    <x-form.input label="Nama Lengkap" name="name" type="text" placeholder="Masukkan nama lengkap sesuai KTM" required />
    
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <x-form.input label="NIM" name="nim" type="text" placeholder="Masukkan NIM" required />
        <x-form.input label="Nomor Telepon (WhatsApp)" name="phone" type="tel" placeholder="08xxxxxxxxxx" required />
    </div>

    <x-form.input label="Email Kampus" name="email" type="email" placeholder="mahasiswa@kampus.ac.id" required />
    
    <div x-data="{ show: false }" class="relative">
        <x-form.input label="Password" name="password" ::type="show ? 'text' : 'password'" placeholder="Buat password" required />
        <button type="button" @click="show = !show" class="absolute right-3 top-9 text-gray-400 hover:text-gray-600 focus:outline-none">
            <i data-lucide="eye" x-show="!show" class="w-5 h-5"></i>
            <i data-lucide="eye-off" x-show="show" class="w-5 h-5" style="display: none;"></i>
        </button>
    </div>

    <div x-data="{ show: false }" class="relative">
        <x-form.input label="Konfirmasi Password" name="password_confirmation" ::type="show ? 'text' : 'password'" placeholder="Ulangi password" required />
        <button type="button" @click="show = !show" class="absolute right-3 top-9 text-gray-400 hover:text-gray-600 focus:outline-none">
            <i data-lucide="eye" x-show="!show" class="w-5 h-5"></i>
            <i data-lucide="eye-off" x-show="show" class="w-5 h-5" style="display: none;"></i>
        </button>
    </div>

    <button type="submit" class="w-full bg-primary-blue text-white py-2.5 rounded-lg font-medium hover:bg-blue-700 transition-colors mt-6">
        Daftar Sekarang
    </button>
</form>

<div class="mt-8 text-center text-sm text-text-secondary">
    Sudah punya akun? 
    <a href="/login" class="text-primary-blue font-medium hover:underline">Masuk di sini</a>
</div>
@endsection
