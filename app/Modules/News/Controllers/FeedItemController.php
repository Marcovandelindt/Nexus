<?php

declare(strict_types=1);

namespace App\Modules\News\Controllers;

use App\Modules\News\Models\FeedItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller;

final class FeedItemController extends Controller
{
    public function markRead(FeedItem $item): RedirectResponse
    {
        $item->update(['is_read' => true]);

        return back();
    }
}
