<x-layouts.app :title="$game->name" :subtitle="$subtitle">

    @if(session('trophy_sync_result'))
        <div class="alert alert--success">
            Trophy sync complete — <strong>{{ session('trophy_sync_result') }}</strong> {{ Str::plural('trophy', session('trophy_sync_result')) }} synced.
        </div>
    @endif

    @if(session('trophy_sync_error'))
        <div class="alert alert--danger">
            {{ session('trophy_sync_error') }}
        </div>
    @endif

    <div class="ps-show-actions">
        <a href="{{ route('playstation.games.index') }}" class="btn btn--secondary btn--sm">← Back</a>
        <a href="{{ route('playstation.games.edit', $game) }}" class="btn btn--secondary btn--sm">Edit</a>
    </div>

    @if($game->coverUrl())
        <div class="ps-game-hero">
            <img src="{{ $game->coverUrl() }}" alt="{{ $game->name }} cover">
        </div>
    @endif

    <div class="ps-game-meta">
        <div class="ps-game-meta__item">
            <span class="ps-game-price__label">Price</span>
            <span class="ps-game-price__value">{{ $game->formattedPrice() ?? '—' }}</span>
        </div>
        @if($game->costs->isNotEmpty())
            <div class="ps-game-meta__item">
                <span class="ps-game-price__label">Total</span>
                <span class="ps-game-price__value">{{ $game->totalPrice($game->costs) }}</span>
            </div>
        @endif
        @if($game->story_completed_at !== null)
            <div class="ps-game-meta__item">
                <span class="ps-game-price__label">Story completed</span>
                <span class="ps-game-price__value">{{ $game->story_completed_at->format('d M Y') }}</span>
            </div>
        @endif
        @if($game->story_completion_minutes !== null)
            <div class="ps-game-meta__item">
                <span class="ps-game-price__label">Story time</span>
                <span class="ps-game-price__value">{{ App\Modules\PlayStation\Models\Game::formatSeconds($game->story_completion_minutes * 60) }}</span>
            </div>
        @endif
    </div>

    <div class="ps-stats ps-stats--4">
        <div class="ps-stat">
            <svg class="ps-stat__icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            <span class="ps-stat__value">{{ App\Modules\PlayStation\Models\Game::formatSeconds($totalSeconds) }}</span>
            <span class="ps-stat__label">Hours played</span>
        </div>
        <div class="ps-stat">
            <svg class="ps-stat__icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0ZM3.75 12h.007v.008H3.75V12Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm-.375 5.25h.007v.008H3.75v-.008Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
            </svg>
            <span class="ps-stat__value">{{ number_format($sessionCount) }}</span>
            <span class="ps-stat__label">Sessions</span>
        </div>
        <div class="ps-stat">
            <svg class="ps-stat__icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
            </svg>
            <span class="ps-stat__value">{{ App\Modules\PlayStation\Models\Game::formatSeconds($avgSeconds) }}</span>
            <span class="ps-stat__label">Average session</span>
        </div>
        <div class="ps-stat">
            <svg class="ps-stat__icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 0 0 7.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 0 0 2.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 0 1 2.916.52 6.003 6.003 0 0 1-5.395 4.972m0 0a6.726 6.726 0 0 1-2.749 1.35m0 0a6.772 6.772 0 0 1-3.044 0" />
            </svg>
            <span class="ps-stat__value">{{ $totalTrophies > 0 ? $earnedCount.' / '.$totalTrophies : '—' }}</span>
            <span class="ps-stat__label">Trophies</span>
        </div>
    </div>

    <div data-component="tabs">

        <nav class="ps-tabs" role="tablist" aria-label="Game sections">
            <button role="tab" aria-selected="true" aria-controls="tab-overview" id="tab-btn-overview" class="ps-tabs__tab">Overview</button>
            <button role="tab" aria-selected="false" aria-controls="tab-notes" id="tab-btn-notes" class="ps-tabs__tab">
                Notes
                @if($game->notes->isNotEmpty())
                    <span class="ps-tabs__count">{{ $game->notes->count() }}</span>
                @endif
            </button>
        </nav>

        <div id="tab-overview" role="tabpanel" aria-labelledby="tab-btn-overview">
            <div class="ps-show-cards">

                @if($game->costs->isNotEmpty())
                    <div class="card" data-component="disclosure">
                        <button type="button" class="card__header card__header--trigger" data-disclosure-trigger aria-expanded="true">
                            <h2 class="card__title">Extra costs</h2>
                            <svg class="card__chevron" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>
                        <div data-disclosure-content>
                            <ul class="ps-cost-list">
                                @foreach($game->costs as $cost)
                                    <li class="ps-cost-list__item">
                                        <span class="ps-cost-list__label">{{ $cost->label }}</span>
                                        <span class="ps-cost-list__price">{{ $cost->formattedPrice() }}</span>
                                    </li>
                                @endforeach
                                <li class="ps-cost-list__item ps-cost-list__item--total">
                                    <span class="ps-cost-list__label">Total</span>
                                    <span class="ps-cost-list__price">{{ $game->totalPrice($game->costs) }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                @endif

                <div class="card" data-component="disclosure">
                    <button type="button" class="card__header card__header--trigger" data-disclosure-trigger aria-expanded="true">
                        <div>
                            <h2 class="card__title">To-do</h2>
                            @if($game->todos->isNotEmpty())
                                @php $pendingCount = $game->todos->where('completed', false)->count(); @endphp
                                <p class="card__subtitle">{{ $pendingCount }} {{ Str::plural('item', $pendingCount) }} open</p>
                            @endif
                        </div>
                        <svg class="card__chevron" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>
                    <div data-disclosure-content>
                        <div>
                            @if($game->todos->isNotEmpty())
                                <ul class="ps-todos-list">
                                    @foreach($game->todos as $todo)
                                        <li class="ps-todos-list__item {{ $todo->completed ? 'ps-todos-list__item--completed' : '' }}">
                                            <form method="POST" action="{{ route('playstation.games.todos.update', [$game, $todo]) }}" class="ps-todos-toggle-form">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="ps-todos-toggle" aria-label="{{ $todo->completed ? 'Mark as open' : 'Mark as done' }}">
                                                    @if($todo->completed)
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                            <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12Zm13.36-1.814a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd" />
                                                        </svg>
                                                    @else
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                        </svg>
                                                    @endif
                                                </button>
                                            </form>
                                            <div class="ps-todos-list__body">
                                                <span class="ps-todos-list__label">{{ $todo->body }}</span>
                                                @if($todo->location)
                                                    <span class="ps-todos-list__location">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                                        </svg>
                                                        {{ $todo->location }}
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="ps-todos-list__meta">
                                                @if($todo->completed && $todo->completed_at)
                                                    <span class="ps-todos-list__date">Done {{ $todo->completed_at->format('d M Y') }}</span>
                                                @endif
                                                <form method="POST" action="{{ route('playstation.games.todos.destroy', [$game, $todo]) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn--danger btn--sm">Remove</button>
                                                </form>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif

                            <form method="POST" action="{{ route('playstation.games.todos.store', $game) }}" class="ps-todos-form">
                                @csrf
                                <div class="ps-todos-form__fields">
                                    <div class="form-group">
                                        <label class="form-label" for="todo-body">To-do</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            id="todo-body"
                                            name="body"
                                            maxlength="1000"
                                            value="{{ old('body') }}"
                                            placeholder="Something to check or do…"
                                        >
                                        @error('body')
                                            <p class="form-error">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label" for="todo-location">Location</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            id="todo-location"
                                            name="location"
                                            maxlength="255"
                                            value="{{ old('location') }}"
                                            placeholder="e.g. World 3-4, Chapter 7…"
                                        >
                                        @error('location')
                                            <p class="form-error">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                                <button type="submit" class="btn btn--secondary">Add to-do</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="card" data-component="disclosure">
                    <div class="card__header">
                        <button type="button" class="card__header-toggle" data-disclosure-trigger aria-expanded="true">
                            <div>
                                <h2 class="card__title">Trophies</h2>
                                @if($totalTrophies > 0)
                                    <p class="card__subtitle">{{ $earnedCount }} / {{ $totalTrophies }} earned</p>
                                @endif
                            </div>
                            <svg class="card__chevron" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>
                        <form method="POST" action="{{ route('playstation.games.trophies.sync', $game) }}" class="form--inline">
                            @csrf
                            <button type="submit" class="btn btn--secondary btn--sm">Sync</button>
                        </form>
                    </div>
                    <div data-disclosure-content>
                        @if($trophies->isEmpty())
                            <p class="ps-trophy-empty">
                                No trophies synced yet. Use the Sync button above to import them.
                            </p>
                        @else
                            <div class="ps-trophies">
                                @foreach(['platinum', 'gold', 'silver', 'bronze'] as $type)
                                    @if($trophiesByType->has($type))
                                        @php $group = $trophiesByType->get($type); @endphp
                                        <div class="ps-trophy-group">
                                            <div class="ps-trophy-group__header">
                                                <span class="ps-trophy-type-label ps-trophy-type-label--{{ $type }}">{{ ucfirst($type) }}</span>
                                                <span class="ps-trophy-group__count">{{ $group->where('earned', true)->count() }} / {{ $group->count() }}</span>
                                            </div>
                                            <ul class="ps-trophy-list">
                                                @foreach($group as $trophy)
                                                    <li class="ps-trophy-item {{ $trophy->earned ? 'ps-trophy-item--earned' : 'ps-trophy-item--unearned' }}">
                                                        @if($trophy->icon_url)
                                                            <img class="ps-trophy-item__icon" src="{{ $trophy->icon_url }}" alt="" loading="lazy">
                                                        @else
                                                            <div class="ps-trophy-item__icon-placeholder">
                                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 0 0 7.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 0 0 2.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 0 1 2.916.52 6.003 6.003 0 0 1-5.395 4.972m0 0a6.726 6.726 0 0 1-2.749 1.35m0 0a6.772 6.772 0 0 1-3.044 0" />
                                                                </svg>
                                                            </div>
                                                        @endif
                                                        <div class="ps-trophy-item__body">
                                                            <div class="ps-trophy-item__title">{{ $trophy->title }}</div>
                                                            @if($trophy->description)
                                                                <div class="ps-trophy-item__desc">{{ $trophy->description }}</div>
                                                            @endif
                                                            <div class="ps-trophy-item__meta">
                                                                @if($trophy->earned_rate !== null)
                                                                    <span class="ps-trophy-item__rate">{{ number_format((float) $trophy->earned_rate, 1) }}% earned</span>
                                                                @endif
                                                                @if($trophy->earned && $trophy->earned_at)
                                                                    <span class="ps-trophy-item__date">{{ $trophy->earned_at->format('d M Y, H:i') }}</span>
                                                                @elseif(! $trophy->earned)
                                                                    <span class="ps-trophy-item__rate">Not earned</span>
                                                                @endif
                                                            </div>
                                                            @if(! $trophy->earned && (float) $trophy->progress_rate > 0)
                                                                <div class="ps-trophy-item__progress">
                                                                    <div class="ps-trophy-item__progress-bar">
                                                                        <div class="ps-trophy-item__progress-fill" data-progress-rate="{{ (int) $trophy->progress_rate }}"></div>
                                                                    </div>
                                                                    <span class="ps-trophy-item__progress-label">{{ (int) $trophy->progress_rate }}% complete</span>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                @if(!empty($chartData['labels']))
                <div class="card ps-chart-card">
                    <div class="card__header">
                        <h2 class="card__title">Monthly playtime</h2>
                    </div>
                    <div class="ps-chart-wrapper">
                        <canvas
                            data-component="ps-game-playtime-chart"
                            data-chart="{{ json_encode($chartData) }}"
                        ></canvas>
                    </div>
                </div>
                @endif

                <div class="card" data-component="disclosure">
                    <button type="button" class="card__header card__header--trigger" data-disclosure-trigger aria-expanded="true">
                        <div>
                            <h2 class="card__title">Sessions</h2>
                            <p class="card__subtitle">{{ $sessions->total() }} total</p>
                        </div>
                        <svg class="card__chevron" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>
                    <div data-disclosure-content>
                        @if($sessions->isEmpty())
                            <p>No sessions recorded for this game.</p>
                        @else
                            <table class="ps-sessions-table">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Start</th>
                                        <th>End</th>
                                        <th>Duration</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($sessions as $session)
                                        <tr>
                                            <td>{{ $session->started_at->format('d M Y') }}</td>
                                            <td>{{ $session->started_at->format('H:i') }}</td>
                                            <td>{{ $session->ended_at->format('H:i') }}</td>
                                            <td>{{ $session->formattedDuration() }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <div class="ps-pagination">
                                {{ $sessions->links() }}
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>

        <div id="tab-notes" role="tabpanel" aria-labelledby="tab-btn-notes" hidden>
            <div class="ps-notes-panel">

                @if($game->notes->isEmpty())
                    <p class="ps-notes-panel__empty">No notes yet. Add one below.</p>
                @else
                    <ul class="ps-notes-list">
                        @foreach($game->notes as $note)
                            <li class="ps-notes-list__item">
                                <p class="ps-notes-list__body">{{ $note->body }}</p>
                                <div class="ps-notes-list__footer">
                                    <span class="ps-notes-list__date">{{ $note->created_at->format('d M Y') }}</span>
                                    <form method="POST" action="{{ route('playstation.games.notes.destroy', [$game, $note]) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn--danger btn--sm">Remove</button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <div class="card">
                    <div class="card__header">
                        <h2 class="card__title">Add note</h2>
                    </div>
                    <form method="POST" action="{{ route('playstation.games.notes.store', $game) }}">
                        @csrf
                        <div class="form-group">
                            <textarea
                                class="form-control"
                                id="note-body"
                                name="body"
                                rows="4"
                                maxlength="5000"
                                placeholder="Tips, things to remember…"
                            >{{ old('body') }}</textarea>
                            @error('body')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn--secondary">Add note</button>
                    </form>
                </div>

            </div>
        </div>

    </div>


</x-layouts.app>
