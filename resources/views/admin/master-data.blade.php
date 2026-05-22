@extends('layouts.app', ['role' => 'admin'])

@section('title', 'Master Data')
@section('page_title', 'Master Data')
@section('page_description', 'Kelola data referensi utama sistem.')

@php
    $breadcrumbs = [
        ['label' => 'Admin', 'url' => '#'],
        ['label' => 'Master Data']
    ];
@endphp

@section('page_actions')
    <button class="flex items-center gap-2 bg-primary-blue text-white px-4 py-2 rounded-lg font-medium hover:bg-blue-700 transition-colors">
        <i data-lucide="plus" class="w-4 h-4"></i>
        <span>Tambah Data</span>
    </button>
@endsection

@section('content')
<div x-data="{ activeTab: 'dosen' }" class="bg-surface border border-border rounded-xl shadow-sm overflow-hidden">
    
    <!-- Tabs Header -->
    <div class="flex overflow-x-auto border-b border-border hide-scrollbar bg-gray-50/50">
        <template x-for="tab in ['dosen', 'mahasiswa', 'prodi', 'ruang', 'periode', 'role']">
            <button 
                @click="activeTab = tab"
                :class="{'border-primary-blue text-primary-blue bg-white': activeTab === tab, 'border-transparent text-text-secondary hover:text-primary-navy hover:bg-gray-50': activeTab !== tab}"
                class="px-6 py-3 border-b-2 font-medium text-sm whitespace-nowrap capitalize transition-colors"
                x-text="tab"
            ></button>
        </template>
    </div>

    <!-- Tab Content -->
    <div class="p-6">
        <div x-show="activeTab === 'dosen'">
            <x-data-table :headers="['NIDN', 'Nama Lengkap', 'Prodi', 'Status', 'Aksi']">
                <tr>
                    <td class="px-6 py-4">0123456789</td>
                    <td class="px-6 py-4 font-medium text-primary-navy">Dr. Alan Turing, M.Kom.</td>
                    <td class="px-6 py-4">Teknik Informatika</td>
                    <td class="px-6 py-4"><x-status-badge status="active" /></td>
                    <td class="px-6 py-4">
                        <button class="text-primary-blue hover:text-blue-700 mr-3"><i data-lucide="edit" class="w-4 h-4"></i></button>
                        <button class="text-danger hover:text-red-700"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                    </td>
                </tr>
            </x-data-table>
        </div>
        
        <div x-show="activeTab !== 'dosen'" style="display: none;">
            <x-empty-state 
                icon="hard-drive" 
                title="Data Kosong" 
                description="Pilih tab yang berbeda atau tambahkan data baru." 
            />
        </div>
    </div>
</div>
@endsection
