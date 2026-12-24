<x-layouts.app title="Movies">

    @if(session('success'))
        <div class="alert alert--success">{{ session('success') }}</div>
    @endif

    @if($slideshowMovies->count() > 1)
    <div class="mv-slideshow" data-component="mv-slideshow">
        @foreach($slideshowMovies as $movie)
        <a
            href="{{ route('movies.show', $movie) }}"
            class="mv-slide{{ $loop->first ? ' is-active' : '' }}"
            aria-hidden="{{ $loop->first ? 'false' : 'true' }}"
            tabindex="{{ $loop->first ? '0' : '-1' }}"
            data-slide
        >
            <img class="mv-slide__bg" src="{{ 'https://image.tmdb.org/t/p/w1280' . $movie->backdrop_path }}" alt="" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
            <div class="mv-slide__overlay">
                @php
                    $isWatched = $movie->total_watches > 0;
                    $genres = array_slice($movie->genres ?? [], 0, 3);
                @endphp
                <div class="mv-slide__badges">
                    @if($isWatched)
                        <span class="mv-slide__badge mv-slide__badge--watched">Watched</span>
                    @endif
                </div>
                <span class="mv-slide__title">{{ $movie->name }}</span>
                <div class="mv-slide__sub">
                    @if(count($genres) > 0)
                        <span>{{ implode(' · ', $genres) }}</span>
                    @endif
                    @if($movie->last_watched_at)
                        <span>Last watched {{ \Carbon\Carbon::parse($movie->last_watched_at)->format('M Y') }}</span>
                    @endif
                </div>
            </div>
        </a>
        @endforeach
    </div>
    @endif

    <div class="mv-filter-bar">
        <form method="GET" action="{{ route('movies.index') }}" class="mv-filter-bar__search-form">
            <input
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Search movies…"
                class="mv-filter-bar__search"
            >
        </form>
        <button type="button" class="btn btn--primary btn--sm" data-modal-trigger="movies-add-modal">
            Add movie
        </button>
    </div>

    @if($movies->isEmpty())
        <div class="card">
            <div class="card__body mv-empty">
                <p>No movies added yet. Click "Add movie" to search TMDB.</p>
            </div>
        </div>
    @else
        <div class="mv-movie-grid">
            @foreach($movies as $movie)
                <a href="{{ route('movies.show', $movie) }}" class="mv-movie-card">
                    <div class="mv-movie-card__poster-wrap">
                        @if($movie->posterUrl())
                            <img class="mv-movie-card__poster" src="{{ $movie->posterUrl() }}" alt="" loading="lazy">
                        @else
                            <div class="mv-movie-card__poster mv-movie-card__poster--placeholder"></div>
                        @endif
                    </div>
                    <div class="mv-movie-card__body">
                        <span class="mv-movie-card__title">{{ $movie->name }}</span>
                        <span class="mv-movie-card__meta">
                            @if($movie->year())
                                {{ $movie->year() }}@if($movie->runtime) · @endif
                            @endif
                            @if($movie->runtime)
                                @php
                                    $h = intdiv($movie->runtime, 60);
                                    $m = $movie->runtime % 60;
                                @endphp
                                {{ $h > 0 ? $h.'h ' : '' }}{{ $m > 0 ? $m.'m' : '' }}
                            @endif
                        </span>
                        @if($movie->status)
                            <span class="mv-movie-card__status">{{ $movie->status }}</span>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>

        @if($movies->hasPages())
            <div class="mv-pagination">
                {{ $movies->links() }}
            </div>
        @endif
    @endif

    {{-- Add movie modal --}}
    <div
        class="modal-backdrop"
        id="movies-add-modal"
        role="dialog"
        aria-modal="true"
        aria-hidden="true"
        aria-labelledby="movies-add-modal-title"
        data-component="modal"
        data-movies-search-url="{{ route('movies.tmdb.search') }}"
        data-movies-add-url="{{ route('movies.store') }}"
        data-csrf="{{ csrf_token() }}"
    >
        <div class="modal mv-add-modal">
            <div class="modal__header">
                <h2 class="modal__title" id="movies-add-modal-title">Add movie</h2>
                <button type="button" class="modal__close" aria-label="Close" data-modal-close>&times;</button>
            </div>
            <input
                type="search"
                class="mv-add-modal__search"
                placeholder="Search TMDB…"
                autocomplete="off"
                data-movies-search-input
            >
            <div class="mv-add-modal__results" data-movies-search-results aria-live="polite"></div>
        </div>
    </div>

</x-layouts.app>
