<x-layouts.app title="Netflix viewing history">

    <div class="nf-review">

        <div class="nf-review__header">
            <div>
                <h1 class="nf-review__title">Netflix viewing history</h1>
                <p class="nf-review__meta">{{ number_format($total) }} entries</p>
            </div>
            <form method="POST" action="{{ route('series.netflix-import.destroy') }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn--secondary btn--sm">Clear &amp; upload new</button>
            </form>
        </div>

        @if(session('import_count'))
            <div class="alert alert--success">
                Loaded {{ number_format(session('import_count')) }} entries from your Netflix history.
            </div>
        @endif

        @foreach($grouped as $showName => $seasons)
            @php $isDone = $showDone[$showName] ?? false; @endphp
            <div class="card nf-show-block {{ $isDone ? 'nf-show-block--done' : '' }}" data-show-block>
                <div class="nf-show-block__header">
                    <label class="nf-show-block__label">
                        <input
                            type="checkbox"
                            class="nf-show-check"
                            {{ $isDone ? 'checked' : '' }}
                            data-toggle-url="{{ route('series.netflix-import.toggle-show') }}"
                            data-show-name="{{ $showName }}"
                        >
                        {{ $showName ?? 'Unknown' }}
                    </label>
                </div>

                @foreach($seasons as $seasonNumber => $rows)
                    <div class="nf-season-block">
                        @if($seasonNumber)
                            <div class="nf-season-block__header">Season {{ $seasonNumber }}</div>
                        @endif
                        <table class="nf-import-table">
                            <tbody>
                                @foreach($rows as $row)
                                    <tr>
                                        <td class="nf-import-table__cell-date">
                                            {{ $row->watched_on?->format('d M Y') ?? '—' }}
                                        </td>
                                        <td>{{ $row->episode_name ?? $row->raw_title }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endforeach
            </div>
        @endforeach

    </div>

    <script type="module">
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

        document.querySelectorAll('.nf-show-check').forEach(checkbox => {
            checkbox.addEventListener('change', async function () {
                const url = this.dataset.toggleUrl;
                const showName = this.dataset.showName;
                const card = this.closest('[data-show-block]');

                try {
                    const res = await fetch(url, {
                        method: 'PATCH',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ show_name: showName }),
                    });
                    const data = await res.json();
                    this.checked = data.is_done;
                    card.classList.toggle('nf-show-block--done', data.is_done);
                } catch {
                    this.checked = !this.checked;
                }
            });
        });
    </script>

</x-layouts.app>
