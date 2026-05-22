@extends('layouts.auth')

@section('title', 'Lupa Password')
@section('auth_subtitle', 'Masukkan email Anda untuk menerima link reset password')

@section('content')
<form action="/login" method="GET" class="space-y-4">
    <x-form.input label="Email" name="email" type="email" placeholder="contoh@email.com" required />

    <button type="submit" class="w-full bg-primary-blue text-white py-2.5 rounded-lg font-medium hover:bg-blue-700 transition-colors mt-6">
        Kirim Link Reset
    </button>
</form>

<div class="mt-8 text-center text-sm text-text-secondary">
    Kembali ke halaman <a href="/login" class="text-primary-blue font-medium hover:underline">Masuk</a>
</div>
@endsection
