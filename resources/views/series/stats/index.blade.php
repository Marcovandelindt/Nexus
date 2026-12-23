<x-layouts.app title="Series — Stats">

    {{-- Year selector --}}
    <div class="se-stats-years">
        @foreach($availableYears as $y)
            <a
                href="{{ route('series.stats', ['year' => $y]) }}"
                class="se-stats-years__pill @if($y === $year) se-stats-years__pill--active @endif"
            >{{ $y }}</a>
        @endforeach
    </div>

    @if($episodeCount === 0)
        <div class="card">
            <div class="card__body se-empty">
                <p>No watches recorded in {{ $year }}.</p>
            </div>
        </div>
    @else

    {{-- Summary cards --}}
    <div class="se-stats-summary">
        <div class="se-stat-card">
            <span class="se-stat-card__value">{{ number_format($episodeCount) }}</span>
            <span class="se-stat-card__label">Episodes watched</span>
        </div>
        <div class="se-stat-card">
            <span class="se-stat-card__value">{{ number_format($showCount) }}</span>
            <span class="se-stat-card__label">Shows watched</span>
        </div>
        <div class="se-stat-card">
            @if($runtimeKnown)
                <span class="se-stat-card__value">{{ floor($totalMinutes / 60) }}<span class="se-stat-card__unit">h</span> {{ $totalMinutes % 60 }}<span class="se-stat-card__unit">m</span></span>
            @else
                <span class="se-stat-card__value">—</span>
            @endif
            <span class="se-stat-card__label">Watch time</span>
        </div>
        <div class="se-stat-card">
            <span class="se-stat-card__value">{{ $firstWatch?->format('d M') ?? '—' }}</span>
            <span class="se-stat-card__label">First watch</span>
        </div>
        <div class="se-stat-card">
            <span class="se-stat-card__value">{{ $lastWatch?->format('d M') ?? '—' }}</span>
            <span class="se-stat-card__label">Last watch</span>
        </div>
    </div>

    {{-- Episodes per month --}}
    <div class="card se-stats-section">
        <div class="card__header">
            <h2 class="card__title">Episodes per month</h2>
        </div>
        <div class="card__body">
            @php $monthMax = $perMonth->max() ?: 1; @endphp
            <div class="se-bar-chart">
                @foreach($perMonth as $month => $count)
                    <div class="se-bar-chart__row">
                        <span class="se-bar-chart__label">{{ DateTime::createFromFormat('!m', $month)->format('M') }}</span>
                        <div class="se-bar-chart__track">
                            <div class="se-bar-chart__bar" style="width: {{ ($count / $monthMax) * 100 }}%"></div>
                        </div>
                        <span class="se-bar-chart__count">{{ $count }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Most watched + By genre --}}
    <div class="se-stats-grid">

        {{-- Most watched series --}}
        <div class="card se-stats-section">
            <div class="card__header">
                <h2 class="card__title">Most watched series</h2>
            </div>
            <ul class="se-top-shows">
                @foreach($mostWatched as $i => $entry)
                    <li class="se-top-show">
                        <span class="se-top-show__rank">{{ $i + 1 }}</span>
                        @if($entry['show']->posterUrl('w92'))
                            <img class="se-top-show__poster" src="{{ $entry['show']->posterUrl('w92') }}" alt="" loading="lazy">
                        @else
                            <div class="se-top-show__poster se-top-show__poster--placeholder"></div>
                        @endif
                        <a href="{{ route('series.shows.show', $entry['show']) }}" class="se-top-show__name">
                            {{ $entry['show']->name }}
                        </a>
                        <span class="se-top-show__count">{{ $entry['count'] }} ep</span>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Series by genre --}}
        <div class="card se-stats-section">
            <div class="card__header">
                <h2 class="card__title">Series by genre</h2>
            </div>
            <div class="card__body">
                @if($byGenre->isEmpty())
                    <p class="se-stats-empty">No genre data available.</p>
                @else
                    @php $genreMax = $byGenre->max() ?: 1; @endphp
                    <div class="se-bar-chart">
                        @foreach($byGenre as $genre => $count)
                            <div class="se-bar-chart__row">
                                <span class="se-bar-chart__label">{{ $genre }}</span>
                                <div class="se-bar-chart__track">
                                    <div class="se-bar-chart__bar" style="width: {{ ($count / $genreMax) * 100 }}%"></div>
                                </div>
                                <span class="se-bar-chart__count">{{ $count }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

    </div>

    @endif

</x-layouts.app>
