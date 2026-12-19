<x-layouts.app :title="$album->name">

    <div class="mu-show-actions">
        <a href="{{ route('music.dashboard') }}" class="btn btn--secondary btn--sm">← Back</a>
    </div>

    <div class="mu-album-hero">
        @if($album->image_url)
            <img class="mu-album-hero__cover" src="{{ $album->image_url }}" alt="{{ $album->name }}">
        @else
            <div class="mu-album-hero__cover-placeholder"></div>
        @endif
        <div class="mu-album-hero__info">
            <div class="mu-album-hero__artists">
                @foreach($album->artists as $artist)
                    <a href="{{ route('music.artists.show', $artist->ulid) }}" class="mu-album-hero__artist-link">{{ $artist->name }}</a>@if(! $loop->last), @endif
                @endforeach
            </div>
            <h1 class="mu-album-hero__title">{{ $album->name }}</h1>
            <div class="mu-album-hero__meta">
                @if($album->release_date)
                    <span>{{ $album->release_date->format('Y') }}</span>
                @endif
                @if($album->total_tracks)
                    <span>{{ $album->total_tracks }} {{ Str::plural('track', $album->total_tracks) }}</span>
                @endif
            </div>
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

    @if($tracks->isNotEmpty())
    <div class="card">
        <div class="card__header">
            <h2 class="card__title">Tracks</h2>
        </div>
        <table class="mu-table">
            <thead>
                <tr>
                    <th class="mu-table__num">#</th>
                    <th>Title</th>
                    <th class="mu-table__num">Plays</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tracks as $track)
                    <tr class="{{ $track->plays_count === 0 ? 'mu-table__row--unplayed' : '' }}">
                        <td class="mu-table__num">{{ $track->track_number ?? '—' }}</td>
                        <td>
                            @if($track->plays_count > 0)
                                <a href="{{ route('music.tracks.show', $track->ulid) }}" class="mu-table__link">{{ $track->title }}</a>
                            @else
                                <span class="mu-table__muted">{{ $track->title }}</span>
                            @endif
                            @if($track->explicit)
                                <span class="mu-explicit-badge">E</span>
                            @endif
                        </td>
                        <td class="mu-table__num">{{ $track->plays_count ?: '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

</x-layouts.app>
