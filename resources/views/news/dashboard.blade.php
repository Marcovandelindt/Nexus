<x-layouts.app title="News">

    <div class="nw-filter-bar">
        <a href="{{ route('news.dashboard') }}"
           class="nw-filter-bar__item {{ $category === null ? 'nw-filter-bar__item--active' : '' }}">
            All
            @if($category === null && $unreadCount > 0)
                <span class="nw-unread-badge">{{ $unreadCount }}</span>
            @endif
        </a>
        <a href="{{ route('news.dashboard', ['category' => 'ai']) }}"
           class="nw-filter-bar__item {{ $category === 'ai' ? 'nw-filter-bar__item--active' : '' }}">
            AI
        </a>
        <a href="{{ route('news.dashboard', ['category' => 'security']) }}"
           class="nw-filter-bar__item {{ $category === 'security' ? 'nw-filter-bar__item--active' : '' }}">
            Security
        </a>
    </div>

    @if($items->isEmpty())
        <p class="nw-empty">No items yet. Run <code>news:sync</code> to fetch your feeds.</p>
    @else
        <ul class="nw-feed-list">
            @foreach($items as $item)
                @include('news._feed-item', ['item' => $item])
            @endforeach
        </ul>

        @if($items->hasPages())
            <div class="nw-pagination">
                {{ $items->appends(request()->query())->links() }}
            </div>
        @endif
    @endif

</x-layouts.app>
