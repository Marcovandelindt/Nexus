<?php

declare(strict_types=1);

namespace App\Modules\News\Controllers;

use App\Modules\News\Models\Feed;
use App\Modules\News\Models\FeedItem;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\View\View;

final class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->query('category');

        if (! in_array($category, ['ai', 'security'], true)) {
            $category = null;
        }

        $items = FeedItem::with('feed')
            ->when(
                $category !== null,
                fn ($q) => $q->whereHas('feed', fn ($q2) => $q2->where('category', $category))
            )
            ->orderBy('is_read')
            ->orderByDesc('published_at')
            ->paginate(30);

        $unreadCount = FeedItem::where('is_read', false)->count();

        $feeds = Feed::where('is_active', true)->orderBy('category')->orderBy('name')->get();

        return view('news.dashboard', compact('items', 'category', 'unreadCount', 'feeds'));
    }
}
