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

    <div class="ps-stats">
        <div class="ps-stat">
            <span class="ps-stat__value">{{ App\Modules\PlayStation\Models\Game::formatSeconds((int) $stats['total_seconds']) }}</span>
            <span class="ps-stat__label">Total playtime</span>
        </div>
        <div class="ps-stat">
            <span class="ps-stat__value">{{ number_format($stats['game_count']) }}</span>
            <span class="ps-stat__label">Games</span>
        </div>
        <div class="ps-stat">
            <span class="ps-stat__value">{{ number_format($stats['session_count']) }}</span>
            <span class="ps-stat__label">Sessions</span>
        </div>
    </div>

    <div class="ps-games-header">
        <p class="ps-games-header__count">
            {{ $games->count() }} {{ Str::plural('game', $games->count()) }}
        </p>
        <button type="button" class="btn btn--primary" data-modal-trigger="sync-modal">
            Sync sessions
        </button>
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
