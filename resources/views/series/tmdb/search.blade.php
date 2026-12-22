<x-layouts.app title="Add series">

    <div class="se-search-bar">
        <a href="{{ route('series.shows.index') }}" class="btn btn--secondary btn--sm">← Back</a>
    </div>

    <div class="card" style="">
        <div class="card__body">
            <form method="GET" action="{{ route('series.tmdb.search') }}" class="se-tmdb-form">
                <input
                    type="search"
                    name="q"
                    value="{{ $query }}"
                    placeholder="Search TMDB for a TV series…"
                    class="se-tmdb-form__input"
                    autofocus
                >
                <button type="submit" class="btn btn--primary">Search</button>
            </form>
        </div>
    </div>

    @if($results !== null)
        @if(empty($results))
            <p class="se-tmdb-empty">No results found for "{{ $query }}".</p>
        @else
            <div class="se-tmdb-results">
                @foreach($results as $result)
                    @php $alreadyAdded = in_array($result['id'], $existingTmdbIds, true); @endphp
                    <div class="se-tmdb-result">
                        @if(! empty($result['poster_path']))
                            <img
                                class="se-tmdb-result__poster"
                                src="https://image.tmdb.org/t/p/w92{{ $result['poster_path'] }}"
                                alt=""
                                loading="lazy"
                            >
                        @else
                            <div class="se-tmdb-result__poster se-tmdb-result__poster--placeholder"></div>
                        @endif
                        <div class="se-tmdb-result__body">
                            <span class="se-tmdb-result__name">{{ $result['name'] }}</span>
                            @if(! empty($result['first_air_date']))
                                <span class="se-tmdb-result__year">{{ substr($result['first_air_date'], 0, 4) }}</span>
                            @endif
                            @if(! empty($result['overview']))
                                <p class="se-tmdb-result__overview">{{ Str::limit($result['overview'], 160) }}</p>
                            @endif
                        </div>
                        <div class="se-tmdb-result__action">
                            @if($alreadyAdded)
                                <span class="se-tmdb-result__added">Added</span>
                            @else
                                <form method="POST" action="{{ route('series.shows.store') }}">
                                    @csrf
                                    <input type="hidden" name="tmdb_id" value="{{ $result['id'] }}">
                                    <button type="submit" class="btn btn--primary btn--sm">Add</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    @endif

</x-layouts.app>
