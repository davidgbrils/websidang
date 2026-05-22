<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Sidang Management System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-background font-sans antialiased text-text-primary">
    <div x-data="{ sidebarOpen: false }" class="min-h-screen flex">
        
        <!-- Sidebar -->
        <x-sidebar :role="$role ?? 'mahasiswa'" />

        <div class="flex-1 flex flex-col min-w-0">
            <!-- Topbar -->
            <x-topbar />

            <!-- Main Content -->
            <main class="flex-1 p-6 lg:p-8 overflow-y-auto bg-background">
                <!-- Page Header -->
                <div class="mb-6">
                    @if(isset($breadcrumbs))
                        <x-breadcrumb :items="$breadcrumbs" />
                    @endif
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mt-2 gap-4">
                        <div>
                            <h1 class="text-2xl font-bold text-primary-navy">@yield('page_title', 'Dashboard')</h1>
                            @hasSection('page_description')
                                <p class="text-text-secondary mt-1">@yield('page_description')</p>
                            @endif
                        </div>
                        <div class="flex items-center gap-3 w-full sm:w-auto">
                            @yield('page_actions')
                        </div>
                    </div>
                </div>

                @if(session('status'))
                    <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                        {{ session('status') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        <p class="font-semibold">Ada data yang perlu diperbaiki.</p>
                        <ul class="mt-2 list-disc pl-5 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Content -->
                @yield('content')
            </main>
        </div>
    </div>
    
    <!-- Initialize Icons -->
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
