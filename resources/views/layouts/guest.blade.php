<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Welcome') - Sidang Management System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-background font-sans antialiased text-text-primary min-h-screen flex flex-col">
    <!-- Optional Header -->
    @hasSection('header')
        <header class="bg-surface border-b border-border py-4 px-6">
            @yield('header')
        </header>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Optional Footer -->
    @hasSection('footer')
        <footer class="bg-surface border-t border-border py-4 px-6 text-center text-sm text-text-secondary">
            @yield('footer')
        </footer>
    @endif

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
