@extends('layouts.auth')

@section('title', 'Reset Password')
@section('auth_subtitle', 'Masukkan password baru Anda')

@section('content')
<form action="/login" method="GET" class="space-y-4">
    <div x-data="{ show: false }" class="relative">
        <x-form.input label="Password Baru" name="password" ::type="show ? 'text' : 'password'" placeholder="Buat password baru" required />
        <button type="button" @click="show = !show" class="absolute right-3 top-9 text-gray-400 hover:text-gray-600 focus:outline-none">
            <i data-lucide="eye" x-show="!show" class="w-5 h-5"></i>
            <i data-lucide="eye-off" x-show="show" class="w-5 h-5" style="display: none;"></i>
        </button>
    </div>

    <div x-data="{ show: false }" class="relative">
        <x-form.input label="Konfirmasi Password Baru" name="password_confirmation" ::type="show ? 'text' : 'password'" placeholder="Ulangi password baru" required />
        <button type="button" @click="show = !show" class="absolute right-3 top-9 text-gray-400 hover:text-gray-600 focus:outline-none">
            <i data-lucide="eye" x-show="!show" class="w-5 h-5"></i>
            <i data-lucide="eye-off" x-show="show" class="w-5 h-5" style="display: none;"></i>
        </button>
    </div>

    <button type="submit" class="w-full bg-primary-blue text-white py-2.5 rounded-lg font-medium hover:bg-blue-700 transition-colors mt-6">
        Simpan Password
    </button>
</form>
@endsection
