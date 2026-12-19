<x-layouts.app title="Import history">

    @if(session('success'))
        <div class="alert alert--success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert--danger">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert--danger">{{ $errors->first() }}</div>
    @endif

    <div class="mu-show-actions">
        <a href="{{ route('music.dashboard') }}" class="btn btn--secondary btn--sm">← Back</a>
    </div>

    <div class="card mu-import-card">
        <div class="card__header">
            <h2 class="card__title">Import Spotify streaming history</h2>
        </div>
        <div class="mu-import-card__body">
            <p class="mu-import-card__hint">
                Request your data from Spotify via <strong>Account → Privacy settings → Download your data</strong>.
                Select <em>Extended streaming history</em> and upload the
                <code>Streaming_History_Audio_*.json</code> files here one by one.
                Duplicate plays are automatically skipped.
            </p>
            <form action="{{ route('music.import.store') }}" method="POST" enctype="multipart/form-data" class="mu-import-form">
                @csrf
                <div class="mu-import-form__field">
                    <label for="file" class="mu-import-form__label">JSON file</label>
                    <input type="file" id="file" name="file" accept=".json" class="mu-import-form__input" required>
                </div>
                <button type="submit" class="btn btn--primary">Import</button>
            </form>
        </div>
    </div>

</x-layouts.app>
