<x-layouts.app title="Music">

    @if(session('success'))
        <div class="alert alert--success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert--danger">{{ session('error') }}</div>
    @endif

    <div class="mu-show-actions">
        <a href="{{ route('music.import.show') }}" class="btn btn--secondary btn--sm">Import history</a>
        @if($connected)
            <form method="POST" action="{{ route('music.sync') }}">
                @csrf
                <button type="submit" class="btn btn--primary btn--sm">Sync recent plays</button>
            </form>
        @endif
    </div>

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

        <div class="mu-dashboard">

            <div class="mu-dashboard__main">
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

                    @if($recentPlays->hasPages())
                        <div class="mu-pagination">
                            {{ $recentPlays->links() }}
                        </div>
                    @endif
                </div>
            </div>

            <aside class="mu-dashboard__sidebar">
                <div class="mu-weekly">
                    <h2 class="mu-weekly__title">This week</h2>

                    <div class="mu-weekly__stats">
                        <div class="mu-weekly__stat">
                            <span class="mu-weekly__stat-value">{{ number_format($weekly['plays']) }}</span>
                            <span class="mu-weekly__stat-label">Plays</span>
                        </div>
                        <div class="mu-weekly__stat">
                            <span class="mu-weekly__stat-value">{{ App\Modules\Music\Models\Play::formatMs($weekly['listeningMs']) }}</span>
                            <span class="mu-weekly__stat-label">Listening time</span>
                        </div>
                    </div>

                    @if($weekly['topTrack'])
                        <div class="mu-weekly__section">
                            <span class="mu-weekly__section-label">Top track</span>
                            <div class="mu-weekly__item">
                                @if($weekly['topTrack']->album->image_url)
                                    <img class="mu-weekly__item-cover" src="{{ $weekly['topTrack']->album->image_url }}" alt="" loading="lazy">
                                @else
                                    <div class="mu-weekly__item-cover-placeholder"></div>
                                @endif
                                <div class="mu-weekly__item-body">
                                    <a href="{{ route('music.tracks.show', $weekly['topTrack']->ulid) }}" class="mu-weekly__item-name">{{ $weekly['topTrack']->title }}</a>
                                    <span class="mu-weekly__item-sub">
                                        @foreach($weekly['topTrack']->artists as $artist)
                                            {{ $artist->name }}@if(! $loop->last), @endif
                                        @endforeach
                                    </span>
                                </div>
                                <span class="mu-weekly__item-count">{{ $weekly['topTrack']->week_play_count }}×</span>
                            </div>
                        </div>
                    @endif

                    @if($weekly['topArtist'])
                        <div class="mu-weekly__section">
                            <span class="mu-weekly__section-label">Top artist</span>
                            <div class="mu-weekly__item">
                                @if($weekly['topArtist']->image_url)
                                    <img class="mu-weekly__item-cover mu-weekly__item-cover--round" src="{{ $weekly['topArtist']->image_url }}" alt="" loading="lazy">
                                @else
                                    <div class="mu-weekly__item-cover-placeholder mu-weekly__item-cover-placeholder--round"></div>
                                @endif
                                <div class="mu-weekly__item-body">
                                    <a href="{{ route('music.artists.show', $weekly['topArtist']->ulid) }}" class="mu-weekly__item-name">{{ $weekly['topArtist']->name }}</a>
                                </div>
                                <span class="mu-weekly__item-count">{{ $weekly['topArtist']->week_play_count }}×</span>
                            </div>
                        </div>
                    @endif

                    @if($weekly['topAlbum'])
                        <div class="mu-weekly__section">
                            <span class="mu-weekly__section-label">Top album</span>
                            <div class="mu-weekly__item">
                                @if($weekly['topAlbum']->image_url)
                                    <img class="mu-weekly__item-cover" src="{{ $weekly['topAlbum']->image_url }}" alt="" loading="lazy">
                                @else
                                    <div class="mu-weekly__item-cover-placeholder"></div>
                                @endif
                                <div class="mu-weekly__item-body">
                                    <a href="{{ route('music.albums.show', $weekly['topAlbum']->ulid) }}" class="mu-weekly__item-name">{{ $weekly['topAlbum']->name }}</a>
                                    <span class="mu-weekly__item-sub">
                                        @foreach($weekly['topAlbum']->artists as $artist)
                                            {{ $artist->name }}@if(! $loop->last), @endif
                                        @endforeach
                                    </span>
                                </div>
                                <span class="mu-weekly__item-count">{{ $weekly['topAlbum']->week_play_count }}×</span>
                            </div>
                        </div>
                    @endif
                </div>
            </aside>

        </div>

    @endif

</x-layouts.app>
