@extends('layouts.auth')

@section('title', 'Masuk')
@section('auth_subtitle', 'Masukkan email dan password untuk mengakses sistem')

@section('content')
<form action="{{ route('login.store') }}" method="POST" class="space-y-4">
    @csrf
    <x-form.input label="Email atau NIM" name="email" type="text" placeholder="Contoh: 1234567890" required />
    
    <div x-data="{ show: false }" class="relative">
        <x-form.input label="Password" name="password" ::type="show ? 'text' : 'password'" placeholder="••••••••" required />
        <button type="button" @click="show = !show" class="absolute right-3 top-9 text-gray-400 hover:text-gray-600 focus:outline-none">
            <i data-lucide="eye" x-show="!show" class="w-5 h-5"></i>
            <i data-lucide="eye-off" x-show="show" class="w-5 h-5" style="display: none;"></i>
        </button>
    </div>

    <div class="flex items-center justify-between mt-4">
        <label class="flex items-center">
            <input type="checkbox" name="remember" value="1" class="rounded border-gray-300 text-primary-blue shadow-sm focus:ring-primary-blue">
            <span class="ml-2 text-sm text-text-secondary">Ingat saya</span>
        </label>
        <a href="/forgot-password" class="text-sm text-primary-blue hover:underline font-medium">Lupa Password?</a>
    </div>

    <button type="submit" class="w-full bg-primary-blue text-white py-2.5 rounded-lg font-medium hover:bg-blue-700 transition-colors mt-6">
        Masuk
    </button>
</form>

<div class="mt-8 text-center text-sm text-text-secondary">
    Belum punya akun? 
    <a href="/register-mahasiswa" class="text-primary-blue font-medium hover:underline">Daftar sebagai Mahasiswa</a>
</div>
@endsection
