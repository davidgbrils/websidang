@extends('layouts.app', ['role' => 'admin'])

@section('title', 'Pendaftaran & Berkas')
@section('page_title', 'Pendaftaran & Berkas')
@section('page_description', 'Verifikasi pendaftaran sidang dan berkas persyaratan mahasiswa.')

@php
    $breadcrumbs = [
        ['label' => 'Admin', 'url' => '#'],
        ['label' => 'Pendaftaran & Berkas']
    ];
@endphp

@section('content')
<x-data-table :headers="['Mahasiswa', 'Judul', 'Tanggal Daftar', 'Berkas', 'Status', 'Aksi']">
    @forelse($pendaftarans ?? collect() as $item)
        @php
            $approved = $item->berkas->where('status', 'approved')->count();
            $pending = $item->berkas->where('status', 'pending')->count();
            $rejected = $item->berkas->where('status', 'rejected')->count();
        @endphp
        <tr>
            <td class="px-6 py-4">
                <p class="font-medium text-primary-navy">{{ $item->mahasiswa->nama }}</p>
                <p class="text-xs text-text-secondary">{{ $item->mahasiswa->nim }} - {{ $item->mahasiswa->prodi?->kode ?? '-' }}</p>
            </td>
            <td class="px-6 py-4 max-w-xs truncate" title="{{ $item->judul_skripsi }}">{{ $item->judul_skripsi }}</td>
            <td class="px-6 py-4">{{ $item->submitted_at?->format('d M Y') ?? '-' }}</td>
            <td class="px-6 py-4 text-xs">
                <span class="text-success">{{ $approved }} approved</span>,
                <span class="text-warning">{{ $pending }} pending</span>,
                <span class="text-danger">{{ $rejected }} rejected</span>
            </td>
            <td class="px-6 py-4"><x-status-badge :status="$item->status" /></td>
            <td class="px-6 py-4">
                <div class="space-y-2">
                    @foreach($item->berkas as $berkas)
                        <div class="flex items-center gap-2">
                            <span class="text-xs w-24 truncate">{{ $berkas->jenis }}</span>
                            <form method="POST" action="{{ route('admin.berkas.approve', $berkas) }}">
                                @csrf
                                <button class="text-xs text-success hover:underline">Approve</button>
                            </form>
                            <form method="POST" action="{{ route('admin.berkas.decline', $berkas) }}" class="flex items-center gap-1">
                                @csrf
                                <input type="hidden" name="catatan_admin" value="Mohon upload ulang berkas yang lebih jelas.">
                                <button class="text-xs text-danger hover:underline">Decline</button>
                            </form>
                        </div>
                    @endforeach
                    <form method="POST" action="{{ route('admin.pendaftaran.validate', $item) }}">
                        @csrf
                        <button class="bg-primary-blue text-white px-3 py-1.5 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                            Validasi Pendaftaran
                        </button>
                    </form>
                </div>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6" class="px-6 py-10 text-center text-text-secondary">Belum ada pendaftaran sidang.</td>
        </tr>
    @endforelse
</x-data-table>
@endsection
