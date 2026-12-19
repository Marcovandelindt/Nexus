<x-layouts.app :title="$track->title">

    <div class="mu-show-actions">
        <a href="{{ route('music.dashboard') }}" class="btn btn--secondary btn--sm">← Back</a>
    </div>

    <div class="mu-track-hero">
        @if($track->album->image_url)
            <img class="mu-track-hero__cover" src="{{ $track->album->image_url }}" alt="{{ $track->album->name }}">
        @else
            <div class="mu-track-hero__cover-placeholder"></div>
        @endif
        <div class="mu-track-hero__info">
            <div class="mu-track-hero__artists">
                @foreach($track->artists as $artist)
                    <a href="{{ route('music.artists.show', $artist->ulid) }}" class="mu-track-hero__artist-link">{{ $artist->name }}</a>@if(! $loop->last), @endif
                @endforeach
            </div>
            <h1 class="mu-track-hero__title">
                {{ $track->title }}
                @if($track->explicit)
                    <span class="mu-explicit-badge">E</span>
                @endif
            </h1>
            <a href="{{ route('music.albums.show', $track->album->ulid) }}" class="mu-track-hero__album">{{ $track->album->name }}</a>
        </div>
    </div>

    <div class="mu-stats">
        <div class="mu-stat">
            <span class="mu-stat__value">{{ number_format($playCount) }}</span>
            <span class="mu-stat__label">Times played</span>
        </div>
        <div class="mu-stat">
            <span class="mu-stat__value">{{ $track->formattedDuration() }}</span>
            <span class="mu-stat__label">Duration</span>
        </div>
        @if($track->popularity !== null)
        <div class="mu-stat">
            <span class="mu-stat__value">{{ $track->popularity }}<span class="mu-stat__unit">/100</span></span>
            <span class="mu-stat__label">Popularity</span>
        </div>
        @endif
    </div>

    @if($playHistory->isNotEmpty())
    <div class="card">
        <div class="card__header">
            <h2 class="card__title">Play history</h2>
        </div>
        <ul class="mu-history-list">
            @foreach($playHistory as $play)
                <li class="mu-history-item">{{ $play->played_at->format('d M Y, H:i') }}</li>
            @endforeach
        </ul>
    </div>
    @endif

</x-layouts.app>
