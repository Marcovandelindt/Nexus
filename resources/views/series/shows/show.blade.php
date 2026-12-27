<x-layouts.app title="{{ $show->name }}">

    @if(session('success'))
        <div class="alert alert--success">{{ session('success') }}</div>
    @endif

    <div class="se-show-actions">
        <a href="{{ route('series.shows.index') }}" class="btn btn--secondary btn--sm">← Back</a>
        <form method="POST" action="{{ route('series.shows.resync', $show) }}">
            @csrf
            <button type="submit" class="btn btn--secondary btn--sm">Resync</button>
        </form>
        <form method="POST" action="{{ route('series.shows.destroy', $show) }}">
            @csrf
            @method('DELETE')
            <button
                type="submit"
                class="btn btn--danger btn--sm"
                data-confirm="Remove &quot;{{ $show->name }}&quot; and all its watch history?"
            >Delete</button>
        </form>
    </div>

    {{-- Hero --}}
    <div class="se-hero">
        @if($show->posterUrl('w342'))
            <img class="se-hero__poster" src="{{ $show->posterUrl('w342') }}" alt="">
        @else
            <div class="se-hero__poster se-hero__poster--placeholder"></div>
        @endif
        <div class="se-hero__info">
            <h1 class="se-hero__title">{{ $show->name }}</h1>
            <div class="se-hero__meta">
                @if($show->year()) <span>{{ $show->year() }}</span> @endif
                @if($show->status) <span>{{ $show->status }}</span> @endif
                @if($show->vote_average) <span>★ {{ number_format((float) $show->vote_average, 1) }}</span> @endif
            </div>
            @if($show->genres)
                <div class="se-hero__genres">
                    @foreach($show->genres as $genre)
                        <span class="se-genre-tag">{{ $genre }}</span>
                    @endforeach
                </div>
            @endif
            @if($show->overview)
                <p class="se-hero__overview">{{ $show->overview }}</p>
            @endif
        </div>
    </div>

    {{-- Cast --}}
    @if($visibleCast->isNotEmpty())
        <div class="se-cast-section">
            <h2 class="se-cast-section__title">Cast</h2>
            <div class="se-cast-grid" id="se-cast-grid">
                @foreach($visibleCast as $member)
                    <a href="{{ route('people.show', $member->tmdb_person_id) }}" class="se-cast-card">
                        <div class="se-cast-card__photo-wrap">
                            @if($member->profileUrl())
                                <img class="se-cast-card__photo" src="{{ $member->profileUrl() }}" alt="" loading="lazy">
                            @else
                                <div class="se-cast-card__photo se-cast-card__photo--placeholder"></div>
                            @endif
                        </div>
                        <div class="se-cast-card__body">
                            <span class="se-cast-card__original-name">{{ $member->original_name }}</span>
                            @if($member->hasRomanizedName())
                                <span class="se-cast-card__roman-name">{{ $member->name }}</span>
                            @endif
                            @if($member->character)
                                <span class="se-cast-card__character">{{ $member->character }}</span>
                            @endif
                            <span class="se-cast-card__episodes">{{ $member->episode_count }} {{ Str::plural('ep', $member->episode_count) }}</span>
                        </div>
                    </a>
                @endforeach

                @foreach($hiddenCast as $member)
                    <a href="{{ route('people.show', $member->tmdb_person_id) }}" class="se-cast-card" data-cast-hidden>
                        <div class="se-cast-card__photo-wrap">
                            @if($member->profileUrl())
                                <img class="se-cast-card__photo" src="{{ $member->profileUrl() }}" alt="" loading="lazy">
                            @else
                                <div class="se-cast-card__photo se-cast-card__photo--placeholder"></div>
                            @endif
                        </div>
                        <div class="se-cast-card__body">
                            <span class="se-cast-card__original-name">{{ $member->original_name }}</span>
                            @if($member->hasRomanizedName())
                                <span class="se-cast-card__roman-name">{{ $member->name }}</span>
                            @endif
                            @if($member->character)
                                <span class="se-cast-card__character">{{ $member->character }}</span>
                            @endif
                            <span class="se-cast-card__episodes">{{ $member->episode_count }} {{ Str::plural('ep', $member->episode_count) }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
            @if($hiddenCast->isNotEmpty())
                <button type="button" class="btn btn--secondary btn--sm se-cast-toggle" data-cast-toggle>
                    Show all {{ $visibleCast->count() + $hiddenCast->count() }} cast members
                </button>
            @endif
        </div>
    @endif

    {{-- Seasons --}}
    <div class="se-seasons" data-show-id="{{ $show->id }}">
        @foreach($show->seasons as $season)
            <div class="card se-season" data-component="disclosure">
                <div class="card__header se-season__header">
                    <button
                        type="button"
                        class="se-season__trigger"
                        data-disclosure-trigger
                        data-season-id="{{ $season->id }}"
                        aria-expanded="false"
                    >
                        <span class="se-season__name">{{ $season->name }}</span>
                        <span class="se-season__meta">
                            {{ $season->episodes->count() }} {{ Str::plural('episode', $season->episodes->count()) }}
                            @if($season->air_date) · {{ $season->air_date->format('Y') }} @endif
                        </span>
                    </button>
                    <button
                        type="button"
                        class="btn btn--secondary btn--sm se-season__bulk-watch"
                        data-watch-episode
                        data-episode-title="{{ $season->name }}"
                        data-watch-url="{{ route('series.season-watches.store', $season) }}"
                    >
                        Mark season watched
                    </button>
                </div>
                <div data-disclosure-content>
                    <ul class="se-episode-list">
                        @foreach($season->episodes as $episode)
                            <li class="se-episode" id="episode-{{ $episode->id }}">
                                <div class="se-episode__row">
                                    <span class="se-episode__num">{{ $episode->episode_number }}</span>
                                    <div class="se-episode__info">
                                        <span class="se-episode__title">{{ $episode->name }}</span>
                                        @if($episode->air_date || $episode->formattedRuntime())
                                            <span class="se-episode__date">
                                                @if($episode->air_date){{ $episode->air_date->format('d M Y') }}@endif
                                                @if($episode->air_date && $episode->formattedRuntime()) · @endif
                                                @if($episode->formattedRuntime()){{ $episode->formattedRuntime() }}@endif
                                            </span>
                                        @endif
                                        @if($episode->overview)
                                            <p class="se-episode__overview">{{ $episode->overview }}</p>
                                        @endif
                                    </div>
                                    <div class="se-episode__actions">
                                        @if($episode->watches->isNotEmpty())
                                            <span class="se-episode__watch-count">{{ $episode->watches->count() }}×</span>
                                        @endif
                                        <button
                                            type="button"
                                            class="btn btn--secondary btn--sm"
                                            data-watch-episode
                                            data-episode-title="S{{ $season->season_number }}E{{ $episode->episode_number }} — {{ $episode->name }}"
                                            data-watch-url="{{ route('series.watches.store', $episode) }}"
                                        >
                                            Mark watched
                                        </button>
                                    </div>
                                </div>

                                {{-- Existing watches --}}
                                @if($episode->watches->isNotEmpty())
                                    <ul class="se-watch-list">
                                        @foreach($episode->watches as $watch)
                                            <li class="se-watch-record">
                                                <span class="se-watch-record__date">{{ $watch->formattedDate() }}</span>
                                                <form method="POST" action="{{ route('series.watches.destroy', $watch) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="se-watch-record__delete">×</button>
                                                </form>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Watch modal --}}
    <div
        class="modal-backdrop"
        id="se-watch-modal"
        role="dialog"
        aria-modal="true"
        aria-hidden="true"
        aria-labelledby="se-watch-modal-title"
    >
        <div class="modal se-watch-modal">
            <div class="modal__header">
                <h2 class="modal__title" id="se-watch-modal-title"></h2>
                <button type="button" class="modal__close" aria-label="Close" data-modal-close>&times;</button>
            </div>
            <form id="se-watch-modal-form" method="POST" action="">
                @csrf
                <div class="se-watch-form__fields">
                    <select name="precision" class="se-watch-form__select" data-watch-precision>
                        <option value="ever">Ooit</option>
                        <option value="year">Jaar</option>
                        <option value="month">Maand &amp; jaar</option>
                        <option value="date" selected>Specifieke datum</option>
                    </select>
                    <input
                        type="date"
                        name="watched_date"
                        class="se-watch-form__date"
                        data-watch-date
                    >
                    <button type="submit" class="btn btn--primary btn--sm">Save</button>
                </div>
            </form>
        </div>
    </div>

</x-layouts.app>
