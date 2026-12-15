<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Nexus' }} — Nexus</title>
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body>
<div class="app-shell">
    <header class="app-topbar topbar">
        <div class="topbar__title">Nexus</div>
        <div class="topbar__actions">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn--secondary btn--sm">Sign out</button>
            </form>
        </div>
    </header>

    <nav class="app-sidebar sidebar" aria-label="Main navigation">
        <div class="sidebar__logo">Nexus</div>

        <div class="sidebar__nav-group">
            <div class="sidebar__nav-label">Platform</div>
            <a href="{{ route('dashboard') }}"
               class="sidebar__nav-item"
               @if(request()->routeIs('dashboard')) aria-current="page" @endif>
                Dashboard
            </a>
        </div>

        @stack('nav-items')
    </nav>

    <main class="app-content content">
        @if(isset($title))
            <div class="content__header">
                <h1 class="content__title">{{ $title }}</h1>
                @isset($subtitle)
                    <p class="content__subtitle">{{ $subtitle }}</p>
                @endisset
            </div>
        @endif

        {{ $slot }}
    </main>
</div>
</body>
</html>
