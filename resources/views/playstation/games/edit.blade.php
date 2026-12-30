<x-layouts.app :title="$game->name" subtitle="Edit game">

    <div class="ps-edit-layout">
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
                >
                <p class="form-hint">JPG, PNG or WebP · max 10 MB</p>
                @error('cover')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="price">Price (€)</label>
                <input
                    type="number"
                    class="form-control"
                    id="price"
                    name="price"
                    step="0.01"
                    min="0"
                    max="9999.99"
                    value="{{ old('price', $game->price) }}"
                    placeholder="e.g. 69.99"
                >
                @error('price')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="np_communication_id">NP Communication ID</label>
                <input
                    type="text"
                    class="form-control"
                    id="np_communication_id"
                    name="np_communication_id"
                    value="{{ old('np_communication_id', $game->np_communication_id) }}"
                    placeholder="e.g. NPWR21471_00"
                    autocomplete="off"
                    spellcheck="false"
                >
                <p class="form-hint">
                    Auto-detected on first trophy sync. Only set this manually if auto-detection fails.
                    Find it on <code>psnprofiles.com</code> or <code>exophase.com</code> in the game URL.
                </p>
                @error('np_communication_id')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label--checkbox">
                    <input
                        type="checkbox"
                        name="is_hidden"
                        value="1"
                        {{ old('is_hidden', $game->is_hidden) ? 'checked' : '' }}
                    >
                    Hide from overview
                </label>
            </div>

            <div class="form-group">
                <label class="form-label" for="story_completed_at">Story completed on</label>
                <input
                    type="date"
                    class="form-control"
                    id="story_completed_at"
                    name="story_completed_at"
                    value="{{ old('story_completed_at', $game->story_completed_at?->format('Y-m-d')) }}"
                >
                @error('story_completed_at')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Story completion time</label>
                <div class="form-row">
                    <input
                        type="number"
                        class="form-control"
                        name="story_completion_hours"
                        min="0"
                        max="9999"
                        placeholder="Hours"
                        value="{{ old('story_completion_hours', $game->story_completion_minutes !== null ? intdiv($game->story_completion_minutes, 60) : '') }}"
                    >
                    <input
                        type="number"
                        class="form-control"
                        name="story_completion_minutes"
                        min="0"
                        max="59"
                        placeholder="Minutes"
                        value="{{ old('story_completion_minutes', $game->story_completion_minutes !== null ? $game->story_completion_minutes % 60 : '') }}"
                    >
                </div>
                @error('story_completion_hours')
                    <p class="form-error">{{ $message }}</p>
                @enderror
                @error('story_completion_minutes')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn btn--primary">Save</button>
        </form>
    </div>

    <div class="card">
        <div class="card__header">
            <div>
                <h2 class="card__title">Extra costs</h2>
                <p class="card__subtitle">DLC, season passes, expansions, etc.</p>
            </div>
        </div>

        @if($game->costs->isNotEmpty())
            <ul class="ps-cost-list">
                @foreach($game->costs as $cost)
                    <li class="ps-cost-list__item">
                        <span class="ps-cost-list__label">{{ $cost->label }}</span>
                        <span class="ps-cost-list__price">{{ $cost->formattedPrice() }}</span>
                        <form method="POST" action="{{ route('playstation.games.costs.destroy', [$game, $cost]) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn--danger btn--sm">Remove</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        @endif

        <form method="POST" action="{{ route('playstation.games.costs.store', $game) }}" class="ps-cost-form">
            @csrf
            <div class="form-group">
                <label class="form-label" for="cost-label">Label</label>
                <input
                    type="text"
                    class="form-control"
                    id="cost-label"
                    name="label"
                    value="{{ old('label') }}"
                    placeholder="e.g. Season Pass"
                    required
                >
                @error('label')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label class="form-label" for="cost-price">Price (€)</label>
                <input
                    type="number"
                    class="form-control"
                    id="cost-price"
                    name="price"
                    step="0.01"
                    min="0"
                    max="9999.99"
                    value="{{ old('price') }}"
                    placeholder="e.g. 19.99"
                    required
                >
                @error('price')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="btn btn--secondary">Add cost</button>
        </form>
    </div>

    </div>

</x-layouts.app>
