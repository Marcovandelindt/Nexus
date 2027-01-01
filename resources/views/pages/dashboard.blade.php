<x-layouts.app title="Dashboard" subtitle="This week">

    <div class="stat-grid">
        <div class="stat-card">
            <span class="stat-card__value">{{ $stats['episodes'] }}</span>
            <span class="stat-card__label">Episodes watched</span>
        </div>
        <div class="stat-card">
            <span class="stat-card__value">{{ \App\Modules\PlayStation\Models\Game::formatSeconds($stats['playstationSeconds']) }}</span>
            <span class="stat-card__label">PlayStation time</span>
        </div>
        <div class="stat-card">
            <span class="stat-card__value">{{ $stats['musicPlays'] }}</span>
            <span class="stat-card__label">Tracks played</span>
        </div>
    </div>

    <div class="timeline">
        @foreach($days as $day)
            <div class="timeline__day {{ $day['isToday'] ? 'timeline__day--today' : '' }}">

                <div class="timeline__day-marker">
                    <div class="timeline__day-dot"></div>
                    <span class="timeline__day-name">{{ $day['shortLabel'] }}</span>
                    <span class="timeline__day-number">{{ $day['date']->format('j') }}</span>
                </div>

                <div class="timeline__day-content">

                    {{-- Series --}}
                    @if($day['series']->isNotEmpty())
                        @if($day['series']->count() === 1)
                            @php $watch = $day['series']->first() @endphp
                            <div class="timeline__entry">
                                <svg class="timeline__entry-icon timeline__entry-icon--series" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 20.25h12m-7.5-3v3m-10.125-3h19.5c.621 0 1.125-.504 1.125-1.125V4.875C21.375 4.254 20.871 3.75 20.25 3.75H3.75c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125Z"/>
                                </svg>
                                <div class="timeline__entry-body">
                                    <span class="timeline__entry-title">{{ $watch->episode?->show?->name }}</span>
                                    <span class="timeline__entry-meta">S{{ $watch->episode?->season?->season_number }}E{{ $watch->episode?->episode_number }}{{ $watch->episode?->name ? ' · ' . $watch->episode->name : '' }}</span>
                                </div>
                            </div>
                        @else
                            <div data-component="disclosure" class="timeline__group">
                                <button type="button" data-disclosure-trigger aria-expanded="false" class="timeline__group-trigger">
                                    <svg class="timeline__entry-icon timeline__entry-icon--series" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 20.25h12m-7.5-3v3m-10.125-3h19.5c.621 0 1.125-.504 1.125-1.125V4.875C21.375 4.254 20.871 3.75 20.25 3.75H3.75c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125Z"/>
                                    </svg>
                                    <span class="timeline__group-label">{{ $day['series']->count() }} {{ $day['series']->count() === 1 ? 'episode' : 'episodes' }}</span>
                                    <svg class="timeline__group-chevron" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
                                    </svg>
                                </button>
                                <div data-disclosure-content>
                                    <div class="timeline__group-items">
                                        @foreach($day['series'] as $watch)
                                            <div class="timeline__entry timeline__entry--nested">
                                                <div class="timeline__entry-body">
                                                    <span class="timeline__entry-title">{{ $watch->episode?->show?->name }}</span>
                                                    <span class="timeline__entry-meta">S{{ $watch->episode?->season?->season_number }}E{{ $watch->episode?->episode_number }}{{ $watch->episode?->name ? ' · ' . $watch->episode->name : '' }}</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endif

                    {{-- Movies --}}
                    @if($day['movies']->isNotEmpty())
                        @if($day['movies']->count() === 1)
                            @php $watch = $day['movies']->first() @endphp
                            <div class="timeline__entry">
                                <svg class="timeline__entry-icon timeline__entry-icon--movies" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m15.75 10.5 5.25-3v9l-5.25-3m-6 3h7.5a2.25 2.25 0 0 0 2.25-2.25V8.25a2.25 2.25 0 0 0-2.25-2.25h-7.5A2.25 2.25 0 0 0 7.5 8.25v8.25a2.25 2.25 0 0 0 2.25 2.25Z"/>
                                </svg>
                                <div class="timeline__entry-body">
                                    <span class="timeline__entry-title">{{ $watch->movie?->name }}</span>
                                    @if($watch->movie?->release_date)
                                        <span class="timeline__entry-meta">{{ $watch->movie->release_date->year }}</span>
                                    @endif
                                </div>
                            </div>
                        @else
                            <div data-component="disclosure" class="timeline__group">
                                <button type="button" data-disclosure-trigger aria-expanded="false" class="timeline__group-trigger">
                                    <svg class="timeline__entry-icon timeline__entry-icon--movies" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m15.75 10.5 5.25-3v9l-5.25-3m-6 3h7.5a2.25 2.25 0 0 0 2.25-2.25V8.25a2.25 2.25 0 0 0-2.25-2.25h-7.5A2.25 2.25 0 0 0 7.5 8.25v8.25a2.25 2.25 0 0 0 2.25 2.25Z"/>
                                    </svg>
                                    <span class="timeline__group-label">{{ $day['movies']->count() }} {{ $day['movies']->count() === 1 ? 'film' : 'films' }}</span>
                                    <svg class="timeline__group-chevron" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
                                    </svg>
                                </button>
                                <div data-disclosure-content>
                                    <div class="timeline__group-items">
                                        @foreach($day['movies'] as $watch)
                                            <div class="timeline__entry timeline__entry--nested">
                                                <div class="timeline__entry-body">
                                                    <span class="timeline__entry-title">{{ $watch->movie?->name }}</span>
                                                    @if($watch->movie?->release_date)
                                                        <span class="timeline__entry-meta">{{ $watch->movie->release_date->year }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endif

                    {{-- PlayStation --}}
                    @if($day['playstation']->isNotEmpty())
                        @if($day['playstation']->count() === 1)
                            @php $session = $day['playstation']->first() @endphp
                            <div class="timeline__entry">
                                <svg class="timeline__entry-icon timeline__entry-icon--playstation" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25m18 0A2.25 2.25 0 0 0 18.75 3H5.25A2.25 2.25 0 0 0 3 5.25m18 0V12a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 12V5.25"/>
                                </svg>
                                <div class="timeline__entry-body">
                                    <span class="timeline__entry-title">{{ $session->game?->name }}</span>
                                    <span class="timeline__entry-meta">{{ \App\Modules\PlayStation\Models\Game::formatSeconds($session->duration_seconds) }}</span>
                                </div>
                            </div>
                        @else
                            <div data-component="disclosure" class="timeline__group">
                                <button type="button" data-disclosure-trigger aria-expanded="false" class="timeline__group-trigger">
                                    <svg class="timeline__entry-icon timeline__entry-icon--playstation" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25m18 0A2.25 2.25 0 0 0 18.75 3H5.25A2.25 2.25 0 0 0 3 5.25m18 0V12a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 12V5.25"/>
                                    </svg>
                                    <span class="timeline__group-label">{{ $day['playstation']->count() }} {{ $day['playstation']->count() === 1 ? 'session' : 'sessions' }}</span>
                                    <svg class="timeline__group-chevron" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
                                    </svg>
                                </button>
                                <div data-disclosure-content>
                                    <div class="timeline__group-items">
                                        @foreach($day['playstation'] as $session)
                                            <div class="timeline__entry timeline__entry--nested">
                                                <div class="timeline__entry-body">
                                                    <span class="timeline__entry-title">{{ $session->game?->name }}</span>
                                                    <span class="timeline__entry-meta">{{ \App\Modules\PlayStation\Models\Game::formatSeconds($session->duration_seconds) }}</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endif

                    {{-- Music --}}
                    @if($day['music']->isNotEmpty())
                        @if($day['music']->count() === 1)
                            @php $play = $day['music']->first() @endphp
                            <div class="timeline__entry">
                                <svg class="timeline__entry-icon timeline__entry-icon--music" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 9l10.5-3m0 6.553v3.75a2.25 2.25 0 0 1-1.632 2.163l-1.32.377a1.803 1.803 0 1 1-.99-3.467l2.31-.66a2.25 2.25 0 0 0 1.632-2.163Zm0 0V2.25L9 5.25v10.303m0 0v3.75a2.25 2.25 0 0 1-1.632 2.163l-1.32.377a1.803 1.803 0 0 1-.99-3.467l2.31-.66A2.25 2.25 0 0 0 9 15.553Z"/>
                                </svg>
                                <div class="timeline__entry-body">
                                    <span class="timeline__entry-title">{{ $play->track?->title }}</span>
                                    <span class="timeline__entry-meta">{{ $play->track?->artists?->pluck('name')->join(', ') }} · {{ $play->played_at->format('H:i') }}</span>
                                </div>
                            </div>
                        @else
                            <div data-component="disclosure" class="timeline__group">
                                <button type="button" data-disclosure-trigger aria-expanded="false" class="timeline__group-trigger">
                                    <svg class="timeline__entry-icon timeline__entry-icon--music" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 9l10.5-3m0 6.553v3.75a2.25 2.25 0 0 1-1.632 2.163l-1.32.377a1.803 1.803 0 1 1-.99-3.467l2.31-.66a2.25 2.25 0 0 0 1.632-2.163Zm0 0V2.25L9 5.25v10.303m0 0v3.75a2.25 2.25 0 0 1-1.632 2.163l-1.32.377a1.803 1.803 0 0 1-.99-3.467l2.31-.66A2.25 2.25 0 0 0 9 15.553Z"/>
                                    </svg>
                                    <span class="timeline__group-label">{{ $day['music']->count() }} {{ $day['music']->count() === 1 ? 'play' : 'plays' }}</span>
                                    <svg class="timeline__group-chevron" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
                                    </svg>
                                </button>
                                <div data-disclosure-content>
                                    <div class="timeline__group-items">
                                        @foreach($day['music'] as $play)
                                            <div class="timeline__entry timeline__entry--nested">
                                                <div class="timeline__entry-body">
                                                    <span class="timeline__entry-title">{{ $play->track?->title }}</span>
                                                    <span class="timeline__entry-meta">{{ $play->track?->artists?->pluck('name')->join(', ') }} · {{ $play->played_at->format('H:i') }}</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endif

                    @if($day['series']->isEmpty() && $day['movies']->isEmpty() && $day['playstation']->isEmpty() && $day['music']->isEmpty())
                        <span class="timeline__empty">No activity</span>
                    @endif

                </div>
            </div>
        @endforeach
    </div>

</x-layouts.app>
