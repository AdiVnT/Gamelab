<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'GameLLab') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <div class="app-shell">

        {{-- Kontrol buka/tutup sidebar di perangkat mobile --}}
        <input type="checkbox" id="sidebar-toggle" class="sidebar-toggle">

        {{-- Sidebar utama --}}
        @includeIf('components.sidebar')
        <label for="sidebar-toggle"
       class="sidebar-overlay"
       aria-label="Tutup menu"></label>

        {{-- Area konten --}}
        <div class="app-main">
            <header class="app-header" aria-label="Header utama">
                @includeIf('components.navbar')
            </header>

            <main class="app-content" id="main-content">
                @yield('content')
            </main>
        </div>

    </div>
</body>
</html>