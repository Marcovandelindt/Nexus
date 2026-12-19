<li class="nw-feed-item {{ $item->is_read ? 'nw-feed-item--read' : '' }}">
    <div class="nw-feed-item__header">
        <a href="{{ $item->url }}" target="_blank" rel="noopener noreferrer" class="nw-feed-item__title">
            {{ $item->title }}
        </a>
        <span class="nw-feed-item__badge nw-feed-item__badge--{{ $item->feed->category }}">
            {{ $item->feed->category }}
        </span>
    </div>

    @if($item->summary)
        <p class="nw-feed-item__summary">{{ $item->summary }}</p>
    @endif

    <div class="nw-feed-item__footer">
        <span class="nw-feed-item__meta">
            {{ $item->feed->name }}
            @if($item->published_at)
                &middot; {{ $item->published_at->diffForHumans() }}
            @endif
        </span>
        @if(! $item->is_read)
            <form action="{{ route('news.items.read', $item->ulid) }}" method="POST" class="nw-feed-item__read-form">
                @csrf
                <button type="submit" class="nw-feed-item__read-btn">Mark as read</button>
            </form>
        @endif
    </div>
</li>
