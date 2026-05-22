@extends('layouts.app', ['role' => 'admin'])

@section('title', 'Penjadwalan Sidang')
@section('page_title', 'Penjadwalan Sidang')
@section('page_description', 'Kelola jadwal sidang, pilih penguji, dan pastikan tidak ada konflik jadwal.')

@php
    $breadcrumbs = [
        ['label' => 'Admin', 'url' => '#'],
        ['label' => 'Penjadwalan Sidang']
    ];
    $readyPendaftarans = ($pendaftarans ?? collect())->filter(fn ($item) => $item->status === 'tervalidasi' && ! $item->sidang);
@endphp

@section('page_actions')
    <a href="/admin/import-excel-jadwal" class="flex items-center gap-2 border border-border text-text-secondary px-4 py-2 rounded-lg font-medium hover:bg-gray-50 transition-colors">
        <i data-lucide="upload-cloud" class="w-4 h-4"></i>
        <span>Import Excel</span>
    </a>
@endsection

@section('content')
<div class="space-y-6">
    <div class="bg-surface border border-border rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-semibold text-primary-navy mb-4">Buat Jadwal Draft</h3>
        @if($readyPendaftarans->isEmpty())
            <p class="text-sm text-text-secondary">Belum ada pendaftaran tervalidasi yang belum dijadwalkan.</p>
        @else
            <form method="POST" action="{{ route('admin.pendaftaran.jadwal.create', $readyPendaftarans->first()) }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @csrf
                <x-form.input label="Tanggal" name="tanggal" type="date" required />
                <x-form.input label="Jam Mulai" name="jam_mulai" type="time" required />
                <x-form.input label="Jam Selesai" name="jam_selesai" type="time" />
                <x-form.input label="Ruang" name="ruang" value="Ruang Sidang 301" />
                <x-form.select label="Penguji 1" name="penguji_1_id" required>
                    @foreach($dosens ?? collect() as $dosen)
                        <option value="{{ $dosen->id }}">{{ $dosen->nama }}</option>
                    @endforeach
                </x-form.select>
                <x-form.select label="Penguji 2" name="penguji_2_id" required>
                    @foreach($dosens ?? collect() as $dosen)
                        <option value="{{ $dosen->id }}">{{ $dosen->nama }}</option>
                    @endforeach
                </x-form.select>
                <x-form.select label="Pembimbing" name="pembimbing_id" required>
                    @foreach($dosens ?? collect() as $dosen)
                        <option value="{{ $dosen->id }}" @selected($readyPendaftarans->first()->pembimbing_id === $dosen->id)>{{ $dosen->nama }}</option>
                    @endforeach
                </x-form.select>
                <div class="md:col-span-2 flex items-end">
                    <button type="submit" class="bg-primary-blue text-white px-6 py-2 rounded-lg font-medium hover:bg-blue-700 transition-colors mb-4">
                        Buat Jadwal untuk {{ $readyPendaftarans->first()->mahasiswa->nama }}
                    </button>
                </div>
            </form>
        @endif
    </div>

    <div class="bg-surface border border-border rounded-xl shadow-sm overflow-hidden">
        <div class="p-4 border-b border-border bg-gray-50/50">
            <h3 class="font-semibold text-primary-navy">Daftar Jadwal</h3>
        </div>
        <table class="w-full text-left text-sm text-text-secondary">
            <thead class="text-xs uppercase bg-gray-50 text-primary-navy font-medium border-b border-border">
                <tr>
                    <th class="px-6 py-3">Mahasiswa</th>
                    <th class="px-6 py-3">Waktu & Ruang</th>
                    <th class="px-6 py-3">Tim Penilai</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse($jadwals ?? collect() as $jadwal)
                    <tr>
                        <td class="px-6 py-4">
                            <p class="font-medium text-primary-navy">{{ $jadwal->sidang->mahasiswa->nama }}</p>
                            <p class="text-xs mt-1">{{ $jadwal->sidang->mahasiswa->nim }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="font-medium text-primary-navy">{{ $jadwal->tanggal->format('d M Y') }}, {{ $jadwal->jam_mulai }}</p>
                            <p class="text-xs mt-1">{{ $jadwal->ruang ?? '-' }}</p>
                        </td>
                        <td class="px-6 py-4">
                            @foreach($jadwal->sidang->penilai as $penilai)
                                <p class="text-xs"><span class="font-medium text-primary-navy">{{ $penilai->pivot->role }}:</span> {{ $penilai->nama }}</p>
                            @endforeach
                        </td>
                        <td class="px-6 py-4"><x-status-badge :status="$jadwal->status" /></td>
                        <td class="px-6 py-4">
                            @if($jadwal->status !== 'published')
                                <form method="POST" action="{{ route('admin.jadwal.publish', $jadwal) }}">
                                    @csrf
                                    <button class="text-success hover:bg-green-50 p-1.5 rounded" title="Publish"><i data-lucide="check" class="w-4 h-4"></i></button>
                                </form>
                            @else
                                <span class="text-xs text-text-secondary">Published</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-text-secondary">Belum ada jadwal.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
