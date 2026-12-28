<x-layouts.app title="Series">

    @if(session('success'))
        <div class="alert alert--success">{{ session('success') }}</div>
    @endif

    @if($slideshowShows->count() > 1)
    <div class="se-slideshow" data-component="se-slideshow">
        @foreach($slideshowShows as $show)
        <a
            href="{{ route('series.shows.show', $show) }}"
            class="se-slide{{ $loop->first ? ' is-active' : '' }}"
            aria-hidden="{{ $loop->first ? 'false' : 'true' }}"
            tabindex="{{ $loop->first ? '0' : '-1' }}"
            data-slide
        >
            <img class="se-slide__bg" src="{{ $show->backdropUrl('w1280') }}" alt="" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
            <div class="se-slide__overlay">
                @php
                    $isComplete  = $show->total_episodes > 0 && $show->watched_episodes >= $show->total_episodes;
                    $isWatching  = ! $isComplete && $show->watched_episodes > 0;
                    $isAbandoned = $isWatching && $show->last_watched_at && \Carbon\Carbon::parse($show->last_watched_at)->lt(now()->subYear());
                    $genres      = array_slice($show->genres ?? [], 0, 3);
                @endphp
                <div class="se-slide__badges">
                    @if($isComplete)
                        <span class="se-slide__badge se-slide__badge--complete">Completed</span>
                    @elseif($isAbandoned)
                        <span class="se-slide__badge se-slide__badge--abandoned">Abandoned</span>
                    @elseif($isWatching)
                        <span class="se-slide__badge se-slide__badge--watching">Watching</span>
                    @endif
                </div>
                <span class="se-slide__title">{{ $show->name }}</span>
                <div class="se-slide__sub">
                    @if(count($genres) > 0)
                        <span>{{ implode(' · ', $genres) }}</span>
                    @endif
                    @if($show->last_watched_at)
                        <span>Last watched {{ \Carbon\Carbon::parse($show->last_watched_at)->format('M Y') }}</span>
                    @endif
                </div>
            </div>
        </a>
        @endforeach
    </div>
    @endif

    <div class="se-filter-bar">
        <form method="GET" action="{{ route('series.shows.index') }}" class="se-filter-bar__search-form">
            <input
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Search series…"
                class="se-filter-bar__search"
            >
        </form>
        @if(Route::has('series.stats'))
        <a href="{{ route('series.stats') }}" class="btn btn--secondary btn--sm">Stats</a>
        @endif
        <button type="button" class="btn btn--primary btn--sm" data-modal-trigger="series-add-modal">
            Add series
        </button>
    </div>

    @if($shows->isEmpty())
        <div class="card">
            <div class="card__body se-empty">
                <p>No series added yet. Click "Add series" to search TMDB.</p>
            </div>
        </div>
    @else
        <div class="se-show-grid">
            @foreach($shows as $show)
                <a href="{{ route('series.shows.show', $show) }}" class="se-show-card">
                    <div class="se-show-card__poster-wrap">
                        @if($show->posterUrl())
                            <img class="se-show-card__poster" src="{{ $show->posterUrl() }}" alt="" loading="lazy">
                        @else
                            <div class="se-show-card__poster se-show-card__poster--placeholder"></div>
                        @endif
                    </div>
                    <div class="se-show-card__body">
                        <span class="se-show-card__title">{{ $show->name }}</span>
                        <span class="se-show-card__meta">
                            @if($show->year()) {{ $show->year() }} · @endif
                            {{ $show->episodes_count }} {{ Str::plural('episode', $show->episodes_count) }}
                        </span>
                        @if($show->status)
                            <span class="se-show-card__status">{{ $show->status }}</span>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>

        @if($shows->hasPages())
            <div class="se-pagination">
                {{ $shows->links() }}
            </div>
        @endif
    @endif

    {{-- Add series modal --}}
    <div
        class="modal-backdrop"
        id="series-add-modal"
        role="dialog"
        aria-modal="true"
        aria-hidden="true"
        aria-labelledby="series-add-modal-title"
        data-component="modal"
        data-series-search-url="{{ route('series.tmdb.search') }}"
        data-series-add-url="{{ route('series.shows.store') }}"
        data-csrf="{{ csrf_token() }}"
    >
        <div class="modal se-add-modal">
            <div class="modal__header">
                <h2 class="modal__title" id="series-add-modal-title">Add series</h2>
                <button type="button" class="modal__close" aria-label="Close" data-modal-close>&times;</button>
            </div>
            <input
                type="search"
                class="se-add-modal__search"
                placeholder="Search TMDB…"
                autocomplete="off"
                data-series-search-input
            >
            <div class="se-add-modal__results" data-series-search-results aria-live="polite"></div>
        </div>
    </div>

</x-layouts.app>
