<x-layouts.app title="PlayStation — Stats">

    {{-- Year selector --}}
    <div class="ps-stats-years">
        <a
            href="{{ route('playstation.stats') }}"
            class="ps-stats-years__pill @if($year === null) ps-stats-years__pill--active @endif"
        >All time</a>
        @foreach($availableYears as $y)
            <a
                href="{{ route('playstation.stats', ['year' => $y]) }}"
                class="ps-stats-years__pill @if($y === $year) ps-stats-years__pill--active @endif"
            >{{ $y }}</a>
        @endforeach
    </div>

    @if($sessionCount === 0)
        <div class="card">
            <div class="card__body">
                <p>No sessions recorded{{ $year ? ' in ' . $year : '' }}.</p>
            </div>
        </div>
    @else

    {{-- Main stat cards --}}
    <div class="ps-stats ps-stats--4">

        <div class="ps-stat">
            <svg class="ps-stat__icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            <span class="ps-stat__value">{{ App\Modules\PlayStation\Models\Game::formatSeconds($totalSeconds) }}</span>
            <span class="ps-stat__label">Total play time</span>
        </div>

        <div class="ps-stat">
            <svg class="ps-stat__icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0ZM3.75 12h.007v.008H3.75V12Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm-.375 5.25h.007v.008H3.75v-.008Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
            </svg>
            <span class="ps-stat__value">{{ number_format($sessionCount) }}</span>
            <span class="ps-stat__label">Sessions</span>
        </div>

        <div class="ps-stat">
            <svg class="ps-stat__icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
            </svg>
            <span class="ps-stat__value">{{ number_format($gameCount) }}</span>
            <span class="ps-stat__label">Games in library</span>
        </div>

        <div class="ps-stat">
            <svg class="ps-stat__icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
            </svg>
            <span class="ps-stat__value">{{ App\Modules\PlayStation\Models\Game::formatSeconds($avgSeconds) }}</span>
            <span class="ps-stat__label">Avg. session duration</span>
        </div>

        @if($longestSession)
        <div class="ps-stat">
            <svg class="ps-stat__icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941" />
            </svg>
            <span class="ps-stat__value">{{ App\Modules\PlayStation\Models\Game::formatSeconds($longestSession->duration_seconds) }}</span>
            <span class="ps-stat__label">Longest session</span>
            <span class="ps-stat__meta">{{ $longestSession->game->name }} &middot; {{ $longestSession->started_at->format('d M Y') }}</span>
        </div>
        @endif

        @if($mostPlayedGame && $mostPlayedGame->sessions_sum_duration_seconds > 0)
        <div class="ps-stat">
            <svg class="ps-stat__icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
            </svg>
            <span class="ps-stat__value">{{ App\Modules\PlayStation\Models\Game::formatSeconds((int) $mostPlayedGame->sessions_sum_duration_seconds) }}</span>
            <span class="ps-stat__label">Most played game</span>
            <span class="ps-stat__meta">{{ $mostPlayedGame->name }}</span>
        </div>
        @endif

        @if($mostTimeDayDate)
        <div class="ps-stat ps-stat--clickable" data-modal-trigger="ps-modal-most-time" role="button" tabindex="0">
            <svg class="ps-stat__icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
            </svg>
            <span class="ps-stat__value">{{ App\Modules\PlayStation\Models\Game::formatSeconds($mostTimeDaySeconds) }}</span>
            <span class="ps-stat__label">Most time in one day</span>
            <span class="ps-stat__meta">{{ \Illuminate\Support\Carbon::parse($mostTimeDayDate)->format('d M Y') }}</span>
        </div>
        @endif

        @if($mostSessionsDayDate)
        <div class="ps-stat ps-stat--clickable" data-modal-trigger="ps-modal-most-sessions" role="button" tabindex="0">
            <svg class="ps-stat__icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 0 1 0 3.75H5.625a1.875 1.875 0 0 1 0-3.75Z" />
            </svg>
            <span class="ps-stat__value">{{ $mostSessionsDayCount }}</span>
            <span class="ps-stat__label">Most sessions in one day</span>
            <span class="ps-stat__meta">{{ \Illuminate\Support\Carbon::parse($mostSessionsDayDate)->format('d M Y') }}</span>
        </div>
        @endif

    </div>

    {{-- Consistency --}}
    <p class="ps-section-title">Consistency</p>
    <div class="ps-stats ps-stats--4 ps-stats--tight">
        <div class="ps-stat">
            <span class="ps-stat__value">{{ number_format($currentStreak) }}</span>
            <span class="ps-stat__label">Current streak</span>
            <span class="ps-stat__meta">Consecutive days gaming</span>
        </div>
        <div class="ps-stat">
            <span class="ps-stat__value">{{ number_format($longestStreak) }}</span>
            <span class="ps-stat__label">Longest streak</span>
            <span class="ps-stat__meta">Days in a row</span>
        </div>
        <div class="ps-stat">
            <span class="ps-stat__value">{{ number_format($totalDaysGamed) }}</span>
            <span class="ps-stat__label">Total days gamed</span>
            <span class="ps-stat__meta">Unique days with a session</span>
        </div>
        <div class="ps-stat">
            <span class="ps-stat__value">{{ $sessionsPerWeek }}</span>
            <span class="ps-stat__label">Sessions per week</span>
            <span class="ps-stat__meta">Avg since first session</span>
        </div>
    </div>
    @if($daysSinceLastPlay !== null)
    <p class="ps-last-played">
        @if($daysSinceLastPlay === 0)
            Last played today
        @else
            Last played {{ $daysSinceLastPlay }} {{ Str::plural('day', $daysSinceLastPlay) }} ago
        @endif
    </p>
    @endif

    {{-- Trophy breakdown --}}
    <div class="ps-trophy-stats">
        <div class="ps-trophy-stat ps-trophy-stat--platinum">
            <span class="ps-trophy-stat__icon ps-trophy-type-label ps-trophy-type-label--platinum">Platinum</span>
            <span class="ps-trophy-stat__count">{{ number_format($trophies['platinum']) }}</span>
            <span class="ps-trophy-stat__label">Platinum</span>
        </div>
        <div class="ps-trophy-stat ps-trophy-stat--gold">
            <span class="ps-trophy-stat__icon ps-trophy-type-label ps-trophy-type-label--gold">Gold</span>
            <span class="ps-trophy-stat__count">{{ number_format($trophies['gold']) }}</span>
            <span class="ps-trophy-stat__label">Gold</span>
        </div>
        <div class="ps-trophy-stat ps-trophy-stat--silver">
            <span class="ps-trophy-stat__icon ps-trophy-type-label ps-trophy-type-label--silver">Silver</span>
            <span class="ps-trophy-stat__count">{{ number_format($trophies['silver']) }}</span>
            <span class="ps-trophy-stat__label">Silver</span>
        </div>
        <div class="ps-trophy-stat ps-trophy-stat--bronze">
            <span class="ps-trophy-stat__icon ps-trophy-type-label ps-trophy-type-label--bronze">Bronze</span>
            <span class="ps-trophy-stat__count">{{ number_format($trophies['bronze']) }}</span>
            <span class="ps-trophy-stat__label">Bronze</span>
        </div>
    </div>

    {{-- Total trophies note --}}
    @if($trophies['total'] > 0)
    <p class="ps-stats-trophy-total">{{ number_format($trophies['total']) }} {{ Str::plural('trophy', $trophies['total']) }} earned total</p>
    @endif

    {{-- Activity by day of week --}}
    <div class="card ps-stats-section">
        <div class="card__header">
            <h2 class="card__title">Activity by day of week</h2>
        </div>
        <div class="card__body">
            <div class="ps-chart-wrapper">
                <canvas
                    data-component="ps-dow-chart"
                    data-chart="{{ json_encode($dowData) }}"
                ></canvas>
            </div>
        </div>
    </div>

    {{-- Session length distribution --}}
    <div class="card ps-stats-section">
        <div class="card__header">
            <h2 class="card__title">Session length distribution</h2>
        </div>
        <div class="card__body">
            <div class="ps-chart-wrapper">
                <canvas
                    data-component="ps-session-length-chart"
                    data-chart="{{ json_encode($sessionLengthData) }}"
                ></canvas>
            </div>
        </div>
    </div>

    {{-- Activity by hour of day --}}
    <div class="card ps-stats-section">
        <div class="card__header">
            <h2 class="card__title">What time did you play</h2>
        </div>
        <div class="card__body">
            <div class="ps-chart-wrapper">
                <canvas
                    data-component="ps-hourly-chart"
                    data-chart="{{ json_encode($hourlyData) }}"
                ></canvas>
            </div>
        </div>
    </div>

    {{-- Modal: most time in one day --}}
    @if($mostTimeDayDate)
    <div class="modal-backdrop" id="ps-modal-most-time" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="ps-modal-most-time-title" data-component="modal">
        <div class="modal modal--wide">
            <div class="modal__header">
                <h2 class="modal__title" id="ps-modal-most-time-title">
                    {{ \Illuminate\Support\Carbon::parse($mostTimeDayDate)->format('d M Y') }} — {{ App\Modules\PlayStation\Models\Game::formatSeconds($mostTimeDaySeconds) }}
                </h2>
                <button type="button" class="modal__close" aria-label="Close" data-modal-close>&times;</button>
            </div>
            <table class="ps-sessions-table">
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Game</th>
                        <th>Duration</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($mostTimeDaySessions as $s)
                    <tr>
                        <td>{{ $s->started_at->format('H:i') }}</td>
                        <td>{{ $s->game->name }}</td>
                        <td>{{ $s->formattedDuration() }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- Modal: most sessions in one day --}}
    @if($mostSessionsDayDate)
    <div class="modal-backdrop" id="ps-modal-most-sessions" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="ps-modal-most-sessions-title" data-component="modal">
        <div class="modal modal--wide">
            <div class="modal__header">
                <h2 class="modal__title" id="ps-modal-most-sessions-title">
                    {{ \Illuminate\Support\Carbon::parse($mostSessionsDayDate)->format('d M Y') }} — {{ $mostSessionsDayCount }} {{ Str::plural('session', $mostSessionsDayCount) }}
                </h2>
                <button type="button" class="modal__close" aria-label="Close" data-modal-close>&times;</button>
            </div>
            <table class="ps-sessions-table">
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Game</th>
                        <th>Duration</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($mostSessionsDaySessions as $s)
                    <tr>
                        <td>{{ $s->started_at->format('H:i') }}</td>
                        <td>{{ $s->game->name }}</td>
                        <td>{{ $s->formattedDuration() }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    @endif

</x-layouts.app>
