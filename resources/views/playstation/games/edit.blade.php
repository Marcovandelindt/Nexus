<x-layouts.app :title="$game->name" subtitle="Edit game">

    <div class="card">
        <div class="card__header">
            <h2 class="card__title">Cover art</h2>
            <a href="{{ route('playstation.games.show', $game) }}" class="btn btn--secondary btn--sm">← Cancel</a>
        </div>

        @if($game->coverUrl())
            <div class="ps-cover-preview">
                <img src="{{ $game->coverUrl() }}" alt="{{ $game->name }} cover">
            </div>
        @endif

        <form
            method="POST"
            action="{{ route('playstation.games.update', $game) }}"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PATCH')

            <div class="form-group">
                <label class="form-label" for="cover">
                    {{ $game->coverUrl() ? 'Replace cover' : 'Upload cover' }}
                </label>
                <input
                    type="file"
                    class="form-control form-control--file"
                    id="cover"
                    name="cover"
                    accept="image/*"
                    required
                >
                <p class="form-hint">JPG, PNG or WebP · max 10 MB</p>
                @error('cover')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn btn--primary">Save</button>
        </form>
    </div>

</x-layouts.app>
