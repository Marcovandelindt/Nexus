<x-layouts.app title="Music">

    @if(session('success'))
        <div class="alert alert--success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert--danger">{{ session('error') }}</div>
    @endif

    @if(! $connected)
        <div class="mu-connect-card">
            <div class="mu-connect-card__body">
                <p class="mu-connect-card__text">Connect your Spotify account to start tracking your listening history.</p>
                <a href="{{ route('music.auth.redirect') }}" class="btn btn--primary">Connect Spotify</a>
            </div>
        </div>
    @else

        <div class="mu-stats">
            <div class="mu-stat">
                <span class="mu-stat__value">{{ number_format($totalPlays) }}</span>
                <span class="mu-stat__label">Total plays</span>
            </div>
            <div class="mu-stat">
                <span class="mu-stat__value">{{ App\Modules\Music\Models\Play::formatMs($totalListeningMs) }}</span>
                <span class="mu-stat__label">Total listening time</span>
            </div>
        </div>

        <div class="card">
            <div class="card__header">
                <h2 class="card__title">Recent plays</h2>
            </div>
            @if($recentPlays->isEmpty())
                <p class="mu-empty">No plays recorded yet. Run <code>music:sync-recently-played</code> to import your history.</p>
            @else
                <ul class="mu-play-list">
                    @foreach($recentPlays as $play)
                        <li class="mu-play-item">
                            @if($play->track->album->image_url)
                                <img class="mu-play-item__cover" src="{{ $play->track->album->image_url }}" alt="" loading="lazy">
                            @else
                                <div class="mu-play-item__cover-placeholder"></div>
                            @endif
                            <div class="mu-play-item__body">
                                <a href="{{ route('music.tracks.show', $play->track->ulid) }}" class="mu-play-item__title">{{ $play->track->title }}</a>
                                <span class="mu-play-item__artist">
                                    @foreach($play->track->artists as $artist)
                                        <a href="{{ route('music.artists.show', $artist->ulid) }}" class="mu-play-item__artist-link">{{ $artist->name }}</a>@if(! $loop->last), @endif
                                    @endforeach
                                </span>
                            </div>
                            <div class="mu-play-item__meta">
                                <a href="{{ route('music.albums.show', $play->track->album->ulid) }}" class="mu-play-item__album">{{ $play->track->album->name }}</a>
                                <span class="mu-play-item__date">{{ $play->played_at->format('d M Y, H:i') }}</span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

    @endif

</x-layouts.app>
