<x-layouts.app title="PlayStation" subtitle="Your gaming library and sessions.">

    @if(session('sync_result'))
        <div class="alert alert--success">
            Sync complete —
            <strong>{{ session('sync_result.imported') }}</strong> new {{ Str::plural('session', session('sync_result.imported')) }} imported,
            {{ session('sync_result.skipped') }} already up to date.
        </div>
    @endif

    @if(session('sync_error'))
        <div class="alert alert--danger">
            {{ session('sync_error') }}
        </div>
    @endif

    <div class="ps-games-header">
        <p class="ps-games-header__count">
            {{ $games->count() }} {{ Str::plural('game', $games->count()) }}
        </p>
        <div class="ps-games-header__actions">
            @if(Route::has('playstation.stats'))
            <a href="{{ route('playstation.stats') }}" class="btn btn--secondary btn--sm">Stats</a>
            @endif
            @if(Route::has('playstation.screensaver'))
            <a href="{{ route('playstation.screensaver') }}" class="btn btn--secondary btn--sm">Sleep mode</a>
            @endif
            <button type="button" class="btn btn--primary btn--sm" data-modal-trigger="sync-modal">
                Sync sessions
            </button>
        </div>
    </div>

    <div class="ps-stats">
        <div class="ps-stat">
            <svg class="ps-stat__icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            <span class="ps-stat__value">{{ App\Modules\PlayStation\Models\Game::formatSeconds((int) $stats['total_seconds']) }}</span>
            <span class="ps-stat__label">Total playtime</span>
        </div>
        <div class="ps-stat">
            <svg class="ps-stat__icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
            </svg>
            <span class="ps-stat__value">{{ number_format($stats['game_count']) }}</span>
            <span class="ps-stat__label">Games</span>
        </div>
        <div class="ps-stat">
            <svg class="ps-stat__icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0ZM3.75 12h.007v.008H3.75V12Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm-.375 5.25h.007v.008H3.75v-.008Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
            </svg>
            <span class="ps-stat__value">{{ number_format($stats['session_count']) }}</span>
            <span class="ps-stat__label">Sessions</span>
        </div>
    </div>

    @if($games->isEmpty())
        <div class="card">
            <p>No games yet — run a sync to import your sessions from PS TimeTracker.</p>
        </div>
    @else
        <div class="ps-games-grid">
            @foreach($games as $game)
                <a href="{{ route('playstation.games.show', $game) }}" class="ps-game-card">
                    @if($game->coverUrl())
                        <div class="ps-game-card__cover">
                            <img src="{{ $game->coverUrl() }}" alt="{{ $game->name }}">
                        </div>
                    @endif
                    <div class="ps-game-card__body">
                        <div class="ps-game-card__platform">{{ $game->platform }}</div>
                        <div class="ps-game-card__name">{{ $game->name }}</div>
                        <div class="ps-game-card__meta">
                            <span>{{ $game->sessions_count }} {{ Str::plural('session', $game->sessions_count) }}</span>
                            <span>{{ $game->formattedTotalPlay() }}</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @endif

    {{-- Sync modal --}}
    <div
        class="modal-backdrop"
        id="sync-modal"
        role="dialog"
        aria-modal="true"
        aria-hidden="true"
        aria-labelledby="sync-modal-title"
        data-component="ps-sync-modal"
    >
        <div class="modal">
            <div class="modal__header">
                <h2 class="modal__title" id="sync-modal-title">Sync sessions</h2>
                <button type="button" class="modal__close" aria-label="Close" data-modal-close>&times;</button>
            </div>

            <form method="POST" action="{{ route('playstation.sync') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="sync-cookie">Session cookie</label>
                    <input
                        type="text"
                        class="form-control"
                        id="sync-cookie"
                        name="cookie"
                        required
                        autocomplete="off"
                        spellcheck="false"
                        placeholder="Paste your _my_app_session value here"
                    >
                    <p class="form-hint">
                        Log in to ps-timetracker.com, then open DevTools →
                        Application → Cookies and copy the value of <code>_my_app_session</code>.
                    </p>
                </div>
                <button type="submit" class="btn btn--primary btn--full">Start sync</button>
            </form>
        </div>
    </div>

</x-layouts.app>
