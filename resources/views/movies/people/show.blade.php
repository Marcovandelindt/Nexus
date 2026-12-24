<x-layouts.app title="{{ $representative->original_name ?? $representative->name }}">

    <div class="mv-movie-actions">
        <a href="javascript:history.back()" class="btn btn--secondary btn--sm">← Back</a>
    </div>

    {{-- Person hero --}}
    @php
        $profileUrl = $representative->profile_path
            ? 'https://image.tmdb.org/t/p/w185' . $representative->profile_path
            : null;
        $totalAppearances = $seriesAppearances->count() + $movieAppearances->count();
    @endphp
    <div class="mv-person-hero">
        @if($profileUrl)
            <img class="mv-person-hero__photo" src="{{ $profileUrl }}" alt="">
        @else
            <div class="mv-person-hero__photo mv-person-hero__photo--placeholder"></div>
        @endif
        <div class="mv-person-hero__info">
            <h1 class="mv-person-hero__name">{{ $representative->original_name ?? $representative->name }}</h1>
            @if(isset($representative->original_name) && isset($representative->name) && $representative->name !== $representative->original_name)
                <span class="mv-person-hero__roman-name">{{ $representative->name }}</span>
            @endif
            <span class="mv-person-hero__meta">{{ $totalAppearances }} {{ Str::plural('appearance', $totalAppearances) }} in your collection</span>
        </div>
    </div>

    {{-- Series appearances --}}
    @if($seriesAppearances->isNotEmpty())
        <div class="mv-appearances-section">
            <h2 class="mv-appearances-section__title">In your series</h2>
            <div class="mv-appearances-grid">
                @foreach($seriesAppearances as $app)
                    @php
                        $posterUrl = $app->poster_path
                            ? 'https://image.tmdb.org/t/p/w185' . $app->poster_path
                            : null;
                    @endphp
                    <a href="{{ route('series.shows.show', ['show' => $app->show_ulid]) }}" class="mv-appearance-card">
                        <div class="mv-appearance-card__poster-wrap">
                            @if($posterUrl)
                                <img class="mv-appearance-card__poster" src="{{ $posterUrl }}" alt="" loading="lazy">
                            @else
                                <div class="mv-appearance-card__poster mv-appearance-card__poster--placeholder"></div>
                            @endif
                        </div>
                        <div class="mv-appearance-card__body">
                            <span class="mv-appearance-card__title">{{ $app->show_name }}</span>
                            @if($app->character)
                                <span class="mv-appearance-card__character">{{ $app->character }}</span>
                            @endif
                            <span class="mv-appearance-card__meta">{{ $app->episode_count }} {{ Str::plural('episode', $app->episode_count) }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Movie appearances --}}
    @if($movieAppearances->isNotEmpty())
        <div class="mv-appearances-section">
            <h2 class="mv-appearances-section__title">In your movies</h2>
            <div class="mv-appearances-grid">
                @foreach($movieAppearances as $app)
                    @php
                        $posterUrl = $app->poster_path
                            ? 'https://image.tmdb.org/t/p/w185' . $app->poster_path
                            : null;
                    @endphp
                    <a href="{{ route('movies.show', ['movie' => $app->movie_ulid]) }}" class="mv-appearance-card">
                        <div class="mv-appearance-card__poster-wrap">
                            @if($posterUrl)
                                <img class="mv-appearance-card__poster" src="{{ $posterUrl }}" alt="" loading="lazy">
                            @else
                                <div class="mv-appearance-card__poster mv-appearance-card__poster--placeholder"></div>
                            @endif
                        </div>
                        <div class="mv-appearance-card__body">
                            <span class="mv-appearance-card__title">{{ $app->movie_name }}</span>
                            @if($app->character)
                                <span class="mv-appearance-card__character">{{ $app->character }}</span>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

</x-layouts.app>
