@props(['role' => 'mahasiswa'])

@php
    $menus = [
        'mahasiswa' => [
            ['label' => 'Dashboard', 'url' => '/mahasiswa/dashboard', 'icon' => 'layout-dashboard'],
            ['label' => 'Pendaftaran Sidang', 'url' => '/mahasiswa/pendaftaran-sidang', 'icon' => 'file-text'],
            ['label' => 'Berkas Persyaratan', 'url' => '/mahasiswa/berkas-persyaratan', 'icon' => 'folder'],
            ['label' => 'Jadwal Sidang', 'url' => '/mahasiswa/jadwal-sidang', 'icon' => 'calendar'],
            ['label' => 'Nilai Sidang', 'url' => '/mahasiswa/nilai-sidang', 'icon' => 'award'],
            ['label' => 'Revisi Sidang', 'url' => '/mahasiswa/revisi-sidang', 'icon' => 'edit'],
            ['label' => 'Notifikasi', 'url' => '/mahasiswa/notifikasi', 'icon' => 'bell'],
            ['label' => 'Profil', 'url' => '/mahasiswa/profil', 'icon' => 'user'],
        ],
        'admin' => [
            ['label' => 'Dashboard', 'url' => '/admin/dashboard', 'icon' => 'layout-dashboard'],
            ['label' => 'Master Data', 'url' => '/admin/master-data', 'icon' => 'database'],
            ['label' => 'Pendaftaran & Berkas', 'url' => '/admin/pendaftaran-berkas', 'icon' => 'folder-open'],
            ['label' => 'Chat Berkas', 'url' => '/admin/chat-berkas', 'icon' => 'message-square'],
            ['label' => 'Penjadwalan Sidang', 'url' => '/admin/penjadwalan-sidang', 'icon' => 'calendar'],
            ['label' => 'Import Excel Jadwal', 'url' => '/admin/import-excel-jadwal', 'icon' => 'upload-cloud'],
            ['label' => 'Perubahan Jadwal', 'url' => '/admin/perubahan-jadwal', 'icon' => 'calendar-clock'],
            ['label' => 'Perubahan Penguji', 'url' => '/admin/perubahan-penguji', 'icon' => 'users'],
            ['label' => 'Sidang Berlangsung', 'url' => '/admin/sidang-berlangsung', 'icon' => 'play-circle'],
            ['label' => 'Penilaian & Publish Nilai', 'url' => '/admin/penilaian-publish-nilai', 'icon' => 'check-square'],
            ['label' => 'Revisi Sidang', 'url' => '/admin/revisi-sidang', 'icon' => 'edit-3'],
            ['label' => 'Dokumen & Template', 'url' => '/admin/dokumen-template', 'icon' => 'file'],
            ['label' => 'Rekap Honor', 'url' => '/admin/rekap-honor', 'icon' => 'dollar-sign'],
            ['label' => 'Laporan', 'url' => '/admin/laporan', 'icon' => 'bar-chart-2'],
            ['label' => 'Notifikasi', 'url' => '/admin/notifikasi', 'icon' => 'bell'],
            ['label' => 'Audit Log', 'url' => '/admin/audit-log', 'icon' => 'list'],
            ['label' => 'Pengaturan', 'url' => '/admin/pengaturan', 'icon' => 'settings'],
        ],
        'operator' => [
            ['label' => 'Dashboard', 'url' => '/admin/dashboard', 'icon' => 'layout-dashboard'],
            ['label' => 'Pendaftaran & Berkas', 'url' => '/admin/pendaftaran-berkas', 'icon' => 'folder-open'],
            ['label' => 'Chat Berkas', 'url' => '/admin/chat-berkas', 'icon' => 'message-square'],
            ['label' => 'Penjadwalan Sidang', 'url' => '/admin/penjadwalan-sidang', 'icon' => 'calendar'],
            ['label' => 'Import Excel Jadwal', 'url' => '/admin/import-excel-jadwal', 'icon' => 'upload-cloud'],
            ['label' => 'Perubahan Penguji', 'url' => '/admin/perubahan-penguji', 'icon' => 'users'],
            ['label' => 'Sidang Berlangsung', 'url' => '/admin/sidang-berlangsung', 'icon' => 'play-circle'],
            ['label' => 'Penilaian & Publish Nilai', 'url' => '/admin/penilaian-publish-nilai', 'icon' => 'check-square'],
            ['label' => 'Rekap Honor', 'url' => '/admin/rekap-honor', 'icon' => 'dollar-sign'],
            ['label' => 'Notifikasi', 'url' => '/admin/notifikasi', 'icon' => 'bell'],
        ],
        'dosen_penguji' => [
            ['label' => 'Dashboard', 'url' => '/dosen-penguji/dashboard', 'icon' => 'layout-dashboard'],
            ['label' => 'Jadwal Sidang', 'url' => '/dosen-penguji/jadwal-sidang', 'icon' => 'calendar'],
            ['label' => 'Mahasiswa Diuji', 'url' => '/dosen-penguji/mahasiswa-diuji', 'icon' => 'users'],
            ['label' => 'Formulir Sidang', 'url' => '/dosen-penguji/formulir-sidang', 'icon' => 'file-text'],
            ['label' => 'Notifikasi', 'url' => '/dosen-penguji/notifikasi', 'icon' => 'bell'],
            ['label' => 'Profil', 'url' => '/dosen-penguji/profil', 'icon' => 'user'],
        ],
        'dosen_pembimbing' => [
            ['label' => 'Dashboard', 'url' => '/dosen-pembimbing/dashboard', 'icon' => 'layout-dashboard'],
            ['label' => 'Mahasiswa Bimbingan', 'url' => '/dosen-pembimbing/mahasiswa-bimbingan', 'icon' => 'users'],
            ['label' => 'Jadwal Sidang Bimbingan', 'url' => '/dosen-pembimbing/jadwal-sidang-bimbingan', 'icon' => 'calendar'],
            ['label' => 'Form Nilai', 'url' => '/dosen-pembimbing/form-nilai', 'icon' => 'check-square'],
            ['label' => 'Form Revisi', 'url' => '/dosen-pembimbing/form-revisi', 'icon' => 'edit'],
            ['label' => 'Notifikasi', 'url' => '/dosen-pembimbing/notifikasi', 'icon' => 'bell'],
            ['label' => 'Profil', 'url' => '/dosen-pembimbing/profil', 'icon' => 'user'],
        ],
        'kaprodi' => [
            ['label' => 'Dashboard', 'url' => '/kaprodi/dashboard', 'icon' => 'layout-dashboard'],
            ['label' => 'Kuota Bimbingan', 'url' => '/kaprodi/kuota-bimbingan', 'icon' => 'pie-chart'],
            ['label' => 'Monitoring Beban Dosen', 'url' => '/kaprodi/monitoring-beban-dosen', 'icon' => 'activity'],
            ['label' => 'Jadwal Sidang', 'url' => '/kaprodi/jadwal-sidang', 'icon' => 'calendar'],
            ['label' => 'Rekap Sidang', 'url' => '/kaprodi/rekap-sidang', 'icon' => 'list'],
            ['label' => 'Laporan', 'url' => '/kaprodi/laporan', 'icon' => 'bar-chart'],
            ['label' => 'Notifikasi', 'url' => '/kaprodi/notifikasi', 'icon' => 'bell'],
            ['label' => 'Profil', 'url' => '/kaprodi/profil', 'icon' => 'user'],
        ],
        'staff' => [
            ['label' => 'Dashboard', 'url' => '/staff/dashboard', 'icon' => 'layout-dashboard'],
            ['label' => 'Jadwal Sidang Hari Ini', 'url' => '/staff/jadwal-sidang-hari-ini', 'icon' => 'calendar'],
            ['label' => 'Presensi Sidang', 'url' => '/staff/presensi-sidang', 'icon' => 'check-circle'],
            ['label' => 'Dokumen Pendukung', 'url' => '/staff/dokumen-pendukung', 'icon' => 'folder'],
            ['label' => 'Notifikasi', 'url' => '/staff/notifikasi', 'icon' => 'bell'],
            ['label' => 'Profil', 'url' => '/staff/profil', 'icon' => 'user'],
        ],
    ];

    $currentMenus = $menus[$role] ?? $menus['mahasiswa'];
    $user = auth()->user();
    $roleLabels = [
        'admin' => 'Admin / Operator Prodi',
        'operator' => 'Operator Prodi',
        'mahasiswa' => 'Mahasiswa',
        'dosen_penguji' => 'Dosen Penguji',
        'dosen_pembimbing' => 'Dosen Pembimbing',
        'kaprodi' => 'Kaprodi',
        'staff' => 'Staff / Petugas Sidang',
    ];
    $displayRole = $roleLabels[$user?->primaryRole() ?? $role] ?? ucfirst(str_replace('_', ' ', $role));
@endphp

<!-- Mobile Sidebar Backdrop -->
<div x-show="sidebarOpen" 
     x-transition.opacity 
     @click="sidebarOpen = false"
     class="fixed inset-0 z-40 bg-gray-900/50 lg:hidden"></div>

<!-- Sidebar -->
<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'" 
       class="fixed inset-y-0 left-0 z-50 w-64 bg-surface border-r border-border transition-transform duration-300 ease-in-out lg:static lg:inset-0 flex flex-col h-screen">
    
    <!-- Logo -->
    <div class="flex items-center justify-center h-16 border-b border-border px-6">
        <a href="/" class="flex items-center gap-2">
            <div class="w-8 h-8 bg-primary-blue rounded-lg flex items-center justify-center">
                <i data-lucide="graduation-cap" class="text-white w-5 h-5"></i>
            </div>
            <span class="text-xl font-bold text-primary-navy">SMS <span class="text-sm font-normal text-text-secondary">App</span></span>
        </a>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
        @foreach($currentMenus as $menu)
            @php
                $isActive = request()->is(trim($menu['url'], '/') . '*');
            @endphp
            <a href="{{ $menu['url'] }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors group {{ $isActive ? 'bg-light-blue text-primary-blue font-medium' : 'text-text-secondary hover:bg-gray-50 hover:text-primary-navy' }}">
                <i data-lucide="{{ $menu['icon'] }}" class="w-5 h-5 {{ $isActive ? 'text-primary-blue' : 'text-gray-400 group-hover:text-primary-navy' }}"></i>
                <span>{{ $menu['label'] }}</span>
            </a>
        @endforeach
    </nav>
    
    <!-- Sidebar Footer -->
    <div class="p-4 border-t border-border space-y-3">
        @auth
            <div class="flex items-center gap-3">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=DBEAFE&color=2563EB" alt="Profile" class="w-9 h-9 rounded-full">
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-primary-navy truncate">{{ $user->name }}</p>
                    <p class="text-xs text-text-secondary truncate">{{ $displayRole }}</p>
                </div>
            </div>
        @endauth
    </div>
</aside>
