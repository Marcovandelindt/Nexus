<x-layouts.app title="{{ $representative->original_name }}">

    <div class="se-show-actions">
        <a href="javascript:history.back()" class="btn btn--secondary btn--sm">← Back</a>
    </div>

    {{-- Person hero --}}
    <div class="se-person-hero">
        @if($representative->profileUrl('w185'))
            <img class="se-person-hero__photo" src="{{ $representative->profileUrl('w185') }}" alt="">
        @else
            <div class="se-person-hero__photo se-person-hero__photo--placeholder"></div>
        @endif
        <div class="se-person-hero__info">
            <h1 class="se-person-hero__name">{{ $representative->original_name }}</h1>
            @if($representative->hasRomanizedName())
                <span class="se-person-hero__roman-name">{{ $representative->name }}</span>
            @endif
            <span class="se-person-hero__meta">{{ $appearances->count() }} {{ Str::plural('show', $appearances->count()) }} in your collection</span>
        </div>
    </div>

    {{-- Appearances --}}
    <div class="se-person-shows">
        @foreach($appearances as $appearance)
            <a href="{{ route('series.shows.show', $appearance->show) }}" class="se-person-show-card">
                <div class="se-person-show-card__poster-wrap">
                    @if($appearance->show->posterUrl('w185'))
                        <img class="se-person-show-card__poster" src="{{ $appearance->show->posterUrl('w185') }}" alt="" loading="lazy">
                    @else
                        <div class="se-person-show-card__poster se-person-show-card__poster--placeholder"></div>
                    @endif
                </div>
                <div class="se-person-show-card__body">
                    <span class="se-person-show-card__title">{{ $appearance->show->name }}</span>
                    @if($appearance->character)
                        <span class="se-person-show-card__character">{{ $appearance->character }}</span>
                    @endif
                    <span class="se-person-show-card__episodes">{{ $appearance->episode_count }} {{ Str::plural('episode', $appearance->episode_count) }}</span>
                </div>
            </a>
        @endforeach
    </div>

</x-layouts.app>
