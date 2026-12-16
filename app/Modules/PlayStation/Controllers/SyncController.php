<?php

declare(strict_types=1);

namespace App\Modules\PlayStation\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\PlayStation\Actions\SyncPlayStationSessions;
use App\Modules\PlayStation\Requests\SyncRequest;
use Illuminate\Http\RedirectResponse;
use Throwable;

final class SyncController extends Controller
{
    public function store(SyncRequest $request, SyncPlayStationSessions $sync): RedirectResponse
    {
        try {
            $result = $sync->execute($request->validated()['cookie']);

            return redirect()
                ->route('playstation.games.index')
                ->with('sync_result', [
                    'imported' => $result->imported,
                    'skipped' => $result->skipped,
                ]);
        } catch (Throwable $e) {
            return redirect()
                ->route('playstation.games.index')
                ->with('sync_error', $e->getMessage());
        }
    }
}
