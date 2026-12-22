<?php

declare(strict_types=1);

namespace App\Modules\Series\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Series\Actions\ResyncShow;
use App\Modules\Series\Models\Show;
use Illuminate\Http\RedirectResponse;

final class ResyncController extends Controller
{
    public function store(Show $show, ResyncShow $action): RedirectResponse
    {
        $action->execute($show);

        return redirect()->route('series.shows.show', $show)
            ->with('success', "\"{$show->name}\" synced.");
    }
}
