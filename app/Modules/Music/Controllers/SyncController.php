<?php

declare(strict_types=1);

namespace App\Modules\Music\Controllers;

use App\Modules\Music\Actions\SyncRecentlyPlayed;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller;

final class SyncController extends Controller
{
    public function store(SyncRecentlyPlayed $action): RedirectResponse
    {
        $count = $action->execute();

        return redirect()->route('music.dashboard')
            ->with('success', "Sync complete — {$count} new ".($count === 1 ? 'play' : 'plays').' added.');
    }
}
