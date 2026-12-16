<x-layouts.app :title="$game->name" :subtitle="$subtitle">

    @if($game->coverUrl())
        <div class="ps-game-hero">
            <img src="{{ $game->coverUrl() }}" alt="{{ $game->name }} cover">
        </div>
    @endif

    <div class="card">
        <div class="card__header">
            <div>
                <h2 class="card__title">Sessions</h2>
                <p class="card__subtitle">{{ $sessions->total() }} total</p>
            </div>
            <div class="ps-show-actions">
                <a href="{{ route('playstation.games.edit', $game) }}" class="btn btn--secondary btn--sm">Edit</a>
                <a href="{{ route('playstation.games.index') }}" class="btn btn--secondary btn--sm">← Back</a>
            </div>
        </div>

        @if($sessions->isEmpty())
            <p>No sessions recorded for this game.</p>
        @else
            <table class="ps-sessions-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Start</th>
                        <th>End</th>
                        <th>Duration</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sessions as $session)
                        <tr>
                            <td>{{ $session->started_at->format('d M Y') }}</td>
                            <td>{{ $session->started_at->format('H:i') }}</td>
                            <td>{{ $session->ended_at->format('H:i') }}</td>
                            <td>{{ $session->formattedDuration() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="ps-pagination">
                {{ $sessions->links() }}
            </div>
        @endif
    </div>

</x-layouts.app>
