<x-layouts.app :title="$artist->name">

    <div class="mu-show-actions">
        <a href="{{ route('music.dashboard') }}" class="btn btn--secondary btn--sm">← Back</a>
    </div>

    <div class="mu-artist-hero">
        @if($artist->image_url)
            <img class="mu-artist-hero__image" src="{{ $artist->image_url }}" alt="{{ $artist->name }}">
        @else
            <div class="mu-artist-hero__image-placeholder"></div>
        @endif
        <div class="mu-artist-hero__info">
            <h1 class="mu-artist-hero__name">{{ $artist->name }}</h1>
            @if(! empty($artist->genres))
                <div class="mu-artist-hero__genres">
                    @foreach($artist->genres as $genre)
                        <span class="mu-genre-tag">{{ $genre }}</span>
                    @endforeach
                </div>
            @endif
            @if($artist->popularity !== null)
                <span class="mu-artist-hero__popularity">Popularity: {{ $artist->popularity }}/100</span>
            @endif
        </div>
    </div>

    <div class="mu-stats">
        <div class="mu-stat">
            <span class="mu-stat__value">{{ number_format($totalPlays) }}</span>
            <span class="mu-stat__label">Total plays</span>
        </div>
        <div class="mu-stat">
            <span class="mu-stat__value">{{ App\Modules\Music\Models\Play::formatMs($totalListeningMs) }}</span>
            <span class="mu-stat__label">Listening time</span>
        </div>
    </div>

    <div class="mu-show-cards">

    @if($tracks->isNotEmpty())
    <div class="card">
        <div class="card__header">
            <h2 class="card__title">Tracks played</h2>
        </div>
        <table class="mu-table">
            <thead>
                <tr>
                    <th>Track</th>
                    <th class="mu-table__num">Plays</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tracks as $track)
                    <tr>
                        <td>
                            <a href="{{ route('music.tracks.show', $track->ulid) }}" class="mu-table__link">{{ $track->title }}</a>
                        </td>
                        <td class="mu-table__num">{{ $track->plays_count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    @if($albums->isNotEmpty())
    <div class="card">
        <div class="card__header">
            <h2 class="card__title">Albums listened</h2>
        </div>
        <ul class="mu-album-list">
            @foreach($albums as $entry)
                <li class="mu-album-item">
                    @if($entry['model']->image_url)
                        <img class="mu-album-item__cover" src="{{ $entry['model']->image_url }}" alt="" loading="lazy">
                    @else
                        <div class="mu-album-item__cover-placeholder"></div>
                    @endif
                    <div class="mu-album-item__body">
                        <a href="{{ route('music.albums.show', $entry['model']->ulid) }}" class="mu-album-item__name">{{ $entry['model']->name }}</a>
                        @if($entry['model']->release_date)
                            <span class="mu-album-item__year">{{ $entry['model']->release_date->format('Y') }}</span>
                        @endif
                    </div>
                    <span class="mu-album-item__count">{{ $entry['play_count'] }} {{ Str::plural('play', $entry['play_count']) }}</span>
                </li>
            @endforeach
        </ul>
    </div>
    @endif

    </div>{{-- .mu-show-cards --}}

</x-layouts.app>
