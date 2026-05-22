@php
    $user = auth()->user();
    $role = $user?->primaryRole() ?? 'guest';
    $roleLabels = [
        'admin' => 'Admin / Operator Prodi',
        'operator' => 'Operator Prodi',
        'mahasiswa' => 'Mahasiswa',
        'dosen_penguji' => 'Dosen Penguji',
        'dosen_pembimbing' => 'Dosen Pembimbing',
        'kaprodi' => 'Kaprodi',
        'staff' => 'Staff / Petugas Sidang',
    ];
    $profileUrls = [
        'admin' => '/admin/pengaturan',
        'operator' => '/admin/pengaturan',
        'mahasiswa' => '/mahasiswa/profil',
        'dosen_penguji' => '/dosen-penguji/profil',
        'dosen_pembimbing' => '/dosen-pembimbing/profil',
        'kaprodi' => '/kaprodi/profil',
        'staff' => '/staff/profil',
    ];
    $settingsUrls = [
        'admin' => '/admin/pengaturan',
        'operator' => '/admin/pengaturan',
        'mahasiswa' => '/mahasiswa/profil',
        'dosen_penguji' => '/dosen-penguji/profil',
        'dosen_pembimbing' => '/dosen-pembimbing/profil',
        'kaprodi' => '/kaprodi/profil',
        'staff' => '/staff/profil',
    ];
    $displayName = $user?->name ?? 'Guest';
    $displayRole = $roleLabels[$role] ?? ucfirst(str_replace('_', ' ', $role));
    $avatarName = urlencode($displayName);
    $profileUrl = $profileUrls[$role] ?? '/login';
    $settingsUrl = $settingsUrls[$role] ?? $profileUrl;
    $notificationUrls = [
        'admin' => '/admin/notifikasi',
        'operator' => '/admin/notifikasi',
        'mahasiswa' => '/mahasiswa/notifikasi',
        'dosen_penguji' => '/dosen-penguji/notifikasi',
        'dosen_pembimbing' => '/dosen-pembimbing/notifikasi',
        'kaprodi' => '/kaprodi/notifikasi',
        'staff' => '/staff/notifikasi',
    ];
    $notificationUrl = $notificationUrls[$role] ?? '#';
    $notifications = $user
        ? \App\Models\Notifikasi::where('user_id', $user->id)->latest()->limit(5)->get()
        : collect();
    $unreadNotificationCount = $user
        ? \App\Models\Notifikasi::where('user_id', $user->id)->whereNull('read_at')->count()
        : 0;
@endphp

<header class="bg-surface h-16 border-b border-border flex items-center justify-between px-4 lg:px-8 z-10 sticky top-0">
    <!-- Mobile Menu Button -->
    <div class="flex items-center gap-4 lg:hidden">
        <button @click="sidebarOpen = true" class="p-2 -ml-2 text-text-secondary hover:text-primary-navy hover:bg-gray-50 rounded-lg transition-colors">
            <i data-lucide="menu" class="w-6 h-6"></i>
        </button>
    </div>

    <!-- Spacer for desktop (since logo is in sidebar) -->
    <div class="hidden lg:block flex-1">
        <!-- Optional Global Search can go here -->
    </div>

    <!-- Right Actions -->
    <div class="flex items-center gap-3 lg:gap-5">
        <!-- Notification -->
        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open" @click.outside="open = false" class="relative p-2 text-text-secondary hover:text-primary-navy hover:bg-gray-50 rounded-full transition-colors">
                <i data-lucide="bell" class="w-5 h-5"></i>
                @if($unreadNotificationCount > 0)
                    <span class="absolute -top-0.5 -right-0.5 min-w-5 h-5 px-1 bg-danger rounded-full ring-2 ring-surface text-[10px] leading-5 text-white text-center">{{ $unreadNotificationCount }}</span>
                @endif
            </button>

            <!-- Dropdown -->
            <div x-show="open" 
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="transform opacity-0 scale-95"
                 x-transition:enter-end="transform opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-75"
                 x-transition:leave-start="transform opacity-100 scale-100"
                 x-transition:leave-end="transform opacity-0 scale-95"
                 class="absolute right-0 mt-2 w-80 bg-surface rounded-xl shadow-lg border border-border overflow-hidden z-50"
                 style="display: none;">
                <div class="p-4 border-b border-border flex justify-between items-center bg-gray-50/50">
                    <h3 class="font-semibold text-primary-navy">Notifikasi</h3>
                    @if($unreadNotificationCount > 0)
                        <form method="POST" action="{{ route('notifications.read-all') }}">
                            @csrf
                            <button type="submit" class="text-xs text-primary-blue hover:underline">Tandai sudah dibaca</button>
                        </form>
                    @endif
                </div>
                <div class="max-h-80 overflow-y-auto">
                    @forelse($notifications as $notification)
                        <a href="{{ $notification->link ?? '#' }}" class="block">
                            <x-notification-item
                                :title="$notification->title"
                                :time="$notification->created_at->diffForHumans()"
                                :is-new="is_null($notification->read_at)"
                                type="info"
                            >
                                {{ $notification->message ?? $notification->body }}
                            </x-notification-item>
                        </a>
                    @empty
                        <div class="p-5 text-sm text-text-secondary text-center">Belum ada notifikasi.</div>
                    @endforelse
                </div>
                <div class="p-3 border-t border-border text-center bg-gray-50/50">
                    <a href="{{ $notificationUrl }}" class="text-sm text-primary-blue hover:underline font-medium">Lihat Semua Notifikasi</a>
                </div>
            </div>
        </div>

        <div class="h-6 w-px bg-border hidden sm:block"></div>

        <!-- Profile Dropdown -->
        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open" @click.outside="open = false" class="flex items-center gap-3 p-1 pr-2 hover:bg-gray-50 rounded-full transition-colors border border-transparent hover:border-border">
                <img src="https://ui-avatars.com/api/?name={{ $avatarName }}&background=DBEAFE&color=2563EB" alt="Profile" class="w-8 h-8 rounded-full">
                <div class="hidden sm:block text-left">
                    <p class="text-sm font-medium text-primary-navy leading-none">{{ $displayName }}</p>
                    <p class="text-xs text-text-secondary mt-1 leading-none">{{ $displayRole }}</p>
                </div>
                <i data-lucide="chevron-down" class="w-4 h-4 text-text-secondary hidden sm:block"></i>
            </button>

            <!-- Dropdown -->
            <div x-show="open" 
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="transform opacity-0 scale-95"
                 x-transition:enter-end="transform opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-75"
                 x-transition:leave-start="transform opacity-100 scale-100"
                 x-transition:leave-end="transform opacity-0 scale-95"
                 class="absolute right-0 mt-2 w-48 bg-surface rounded-xl shadow-lg border border-border py-1 z-50"
                 style="display: none;">
                <div class="px-4 py-3 border-b border-border">
                    <p class="text-sm font-semibold text-primary-navy truncate">{{ $displayName }}</p>
                    <p class="text-xs text-text-secondary mt-1 truncate">{{ $displayRole }}</p>
                </div>
                <a href="{{ $profileUrl }}" class="flex items-center gap-2 px-4 py-2 text-sm text-text-secondary hover:text-primary-navy hover:bg-gray-50">
                    <i data-lucide="user" class="w-4 h-4"></i>
                    Profil Saya
                </a>
                <a href="{{ $settingsUrl }}" class="flex items-center gap-2 px-4 py-2 text-sm text-text-secondary hover:text-primary-navy hover:bg-gray-50">
                    <i data-lucide="settings" class="w-4 h-4"></i>
                    Pengaturan
                </a>
                <div class="h-px bg-border my-1"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-sm text-danger hover:bg-red-50 text-left">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
