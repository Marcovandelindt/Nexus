<x-layouts.app title="{{ $movie->name }}">

    @if(session('success'))
        <div class="alert alert--success">{{ session('success') }}</div>
    @endif

    <div class="mv-movie-actions">
        <a href="{{ route('movies.index') }}" class="btn btn--secondary btn--sm">← Back</a>
        <form method="POST" action="{{ route('movies.destroy', $movie) }}">
            @csrf
            @method('DELETE')
            <button
                type="submit"
                class="btn btn--danger btn--sm"
                data-confirm="Remove &quot;{{ $movie->name }}&quot; and all its watch history?"
            >Delete</button>
        </form>
    </div>

    {{-- Hero --}}
    <div class="mv-hero">
        @if($movie->posterUrl('w342'))
            <img class="mv-hero__poster" src="{{ $movie->posterUrl('w342') }}" alt="">
        @else
            <div class="mv-hero__poster mv-hero__poster--placeholder"></div>
        @endif
        <div class="mv-hero__info">
            <h1 class="mv-hero__title">{{ $movie->name }}</h1>
            <div class="mv-hero__meta">
                @if($movie->year()) <span>{{ $movie->year() }}</span> @endif
                @if($movie->status) <span>{{ $movie->status }}</span> @endif
                @if($movie->vote_average) <span>★ {{ number_format((float) $movie->vote_average, 1) }}</span> @endif
                @if($movie->formattedRuntime()) <span class="mv-hero__runtime">{{ $movie->formattedRuntime() }}</span> @endif
            </div>
            @if($movie->genres)
                <div class="mv-hero__genres">
                    @foreach($movie->genres as $genre)
                        <span class="mv-genre-tag">{{ $genre }}</span>
                    @endforeach
                </div>
            @endif
            @if($movie->overview)
                <p class="mv-hero__overview">{{ $movie->overview }}</p>
            @endif
        </div>
    </div>

    {{-- Cast --}}
    @if($visibleCast->isNotEmpty())
        <div class="mv-cast-section">
            <h2 class="mv-cast-section__title">Cast</h2>
            <div class="mv-cast-grid">
                @foreach($visibleCast as $member)
                    <a href="{{ route('people.show', $member->tmdb_person_id) }}" class="mv-cast-card">
                        <div class="mv-cast-card__photo-wrap">
                            @if($member->profileUrl())
                                <img class="mv-cast-card__photo" src="{{ $member->profileUrl() }}" alt="" loading="lazy">
                            @else
                                <div class="mv-cast-card__photo mv-cast-card__photo--placeholder"></div>
                            @endif
                        </div>
                        <div class="mv-cast-card__body">
                            <span class="mv-cast-card__original-name">{{ $member->original_name }}</span>
                            @if($member->hasRomanizedName())
                                <span class="mv-cast-card__roman-name">{{ $member->name }}</span>
                            @endif
                            @if($member->character)
                                <span class="mv-cast-card__character">{{ $member->character }}</span>
                            @endif
                        </div>
                    </a>
                @endforeach

                @foreach($hiddenCast as $member)
                    <a href="{{ route('people.show', $member->tmdb_person_id) }}" class="mv-cast-card" data-mv-cast-hidden>
                        <div class="mv-cast-card__photo-wrap">
                            @if($member->profileUrl())
                                <img class="mv-cast-card__photo" src="{{ $member->profileUrl() }}" alt="" loading="lazy">
                            @else
                                <div class="mv-cast-card__photo mv-cast-card__photo--placeholder"></div>
                            @endif
                        </div>
                        <div class="mv-cast-card__body">
                            <span class="mv-cast-card__original-name">{{ $member->original_name }}</span>
                            @if($member->hasRomanizedName())
                                <span class="mv-cast-card__roman-name">{{ $member->name }}</span>
                            @endif
                            @if($member->character)
                                <span class="mv-cast-card__character">{{ $member->character }}</span>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
            @if($hiddenCast->isNotEmpty())
                <button type="button" class="btn btn--secondary btn--sm mv-cast-toggle" data-mv-cast-toggle>
                    Show all {{ $visibleCast->count() + $hiddenCast->count() }} cast members
                </button>
            @endif
        </div>
    @endif

    {{-- Watch history --}}
    <div class="mv-watch-section">
        <h2 class="mv-cast-section__title">Watch history</h2>
        <button
            type="button"
            class="btn btn--primary btn--sm"
            data-watch-movie
            data-movie-title="{{ $movie->name }}"
            data-watch-url="{{ route('movies.watches.store', $movie) }}"
        >
            Mark watched
        </button>

        @if($movie->watches->isNotEmpty())
            <ul class="mv-watch-list">
                @foreach($movie->watches as $watch)
                    <li class="mv-watch-record">
                        <span class="mv-watch-record__date">{{ $watch->formattedDate() }}</span>
                        <form method="POST" action="{{ route('movies.watches.destroy', $watch) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="mv-watch-record__delete">×</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    {{-- Watch modal --}}
    <div
        class="modal-backdrop"
        id="mv-watch-modal"
        role="dialog"
        aria-modal="true"
        aria-hidden="true"
        aria-labelledby="mv-watch-modal-title"
    >
        <div class="modal mv-watch-modal">
            <div class="modal__header">
                <h2 class="modal__title" id="mv-watch-modal-title"></h2>
                <button type="button" class="modal__close" aria-label="Close" data-modal-close>&times;</button>
            </div>
            <form id="mv-watch-modal-form" method="POST" action="">
                @csrf
                <div class="mv-watch-form__fields">
                    <select name="precision" class="mv-watch-form__select" data-watch-precision>
                        <option value="ever">Ooit</option>
                        <option value="year">Jaar</option>
                        <option value="month">Maand &amp; jaar</option>
                        <option value="date" selected>Specifieke datum</option>
                    </select>
                    <input
                        type="date"
                        name="watched_date"
                        class="mv-watch-form__date"
                        data-watch-date
                    >
                    <button type="submit" class="btn btn--primary btn--sm">Save</button>
                </div>
            </form>
        </div>
    </div>

</x-layouts.app>
