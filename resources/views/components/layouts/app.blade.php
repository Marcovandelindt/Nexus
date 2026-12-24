<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Nexus' }} — Nexus</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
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

        @if(Route::has('playstation.games.index') || Route::has('music.dashboard') || Route::has('news.dashboard') || Route::has('series.shows.index') || Route::has('movies.index'))
        <div class="sidebar__nav-group">
            <div class="sidebar__nav-label">Modules</div>
            @if(Route::has('playstation.games.index'))
            <a href="{{ route('playstation.games.index') }}"
               class="sidebar__nav-item"
               @if(request()->routeIs('playstation.*')) aria-current="page" @endif>
                PlayStation
            </a>
            @endif
            @if(Route::has('music.dashboard'))
            <a href="{{ route('music.dashboard') }}"
               class="sidebar__nav-item"
               @if(request()->routeIs('music.*')) aria-current="page" @endif>
                Music
            </a>
            @endif
            @if(Route::has('news.dashboard'))
            <a href="{{ route('news.dashboard') }}"
               class="sidebar__nav-item"
               @if(request()->routeIs('news.*')) aria-current="page" @endif>
                News
            </a>
            @endif
            @if(Route::has('series.shows.index'))
            <a href="{{ route('series.shows.index') }}"
               class="sidebar__nav-item"
               @if(request()->routeIs('series.*')) aria-current="page" @endif>
                Series
            </a>
            @if(Route::has('series.stats'))
            <a href="{{ route('series.stats') }}"
               class="sidebar__nav-item sidebar__nav-item--sub"
               @if(request()->routeIs('series.stats')) aria-current="page" @endif>
                Stats
            </a>
            @endif
            @endif
            @if(Route::has('movies.index'))
            <a href="{{ route('movies.index') }}"
               class="sidebar__nav-item"
               @if(request()->routeIs('movies.*') || request()->routeIs('people.*')) aria-current="page" @endif>
                Movies
            </a>
            @endif
        </div>
        @endif

        @stack('nav-items')
    </nav>

    <button id="back-to-top" class="back-to-top" aria-label="Back to top">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M18 15l-6-6-6 6"/>
        </svg>
    </button>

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
