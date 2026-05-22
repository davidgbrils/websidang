<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Auth') - Sidang Management System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-background font-sans antialiased text-text-primary min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-surface rounded-xl shadow-sm border border-border p-8">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-primary-navy">Sidang Management System</h1>
            @hasSection('auth_subtitle')
                <p class="text-text-secondary mt-2">@yield('auth_subtitle')</p>
            @endif
        </div>

        @if(session('status'))
            <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        @yield('content')
    </div>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
