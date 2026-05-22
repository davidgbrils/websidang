@extends('layouts.app')

@section('title', 'Notifikasi')
@section('page_title', 'Notifikasi')
@section('page_description', 'Semua pemberitahuan terkait akun dan aktivitas Anda.')

@php
    $breadcrumbs = [
        ['label' => 'Mahasiswa', 'url' => '#'],
        ['label' => 'Notifikasi']
    ];
    $notifications = $latestNotifications ?? \App\Models\Notifikasi::where('user_id', auth()->id())->latest()->get();
@endphp

@section('page_actions')
    <button class="text-sm font-medium text-primary-blue hover:underline">Tandai Semua Dibaca</button>
@endsection

@section('content')
<div class="bg-surface border border-border rounded-xl shadow-sm overflow-hidden max-w-4xl">
    <div class="p-4 border-b border-border flex justify-between items-center bg-gray-50/50">
        <h3 class="font-semibold text-primary-navy">Bulan Ini</h3>
    </div>
    <div class="divide-y divide-border">
        @forelse($notifications as $notification)
            <x-notification-item :title="$notification->title" :time="$notification->created_at->diffForHumans()" :is-new="is_null($notification->read_at)" type="info">
                {{ $notification->message ?? $notification->body }}
            </x-notification-item>
        @empty
            <x-empty-state icon="bell" title="Belum Ada Notifikasi" description="Notifikasi aktivitas sidang akan muncul di sini." />
        @endforelse
    </div>
    
    <div class="p-4 flex justify-center border-t border-border">
        <button class="px-4 py-2 border border-border rounded-lg text-sm font-medium text-text-secondary hover:bg-gray-50 transition-colors">
            Muat Lebih Banyak
        </button>
    </div>
</div>
@endsection
