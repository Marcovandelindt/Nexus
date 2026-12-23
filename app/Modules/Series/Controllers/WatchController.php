<?php

declare(strict_types=1);

namespace App\Modules\Series\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Series\Actions\RecordWatch;
use App\Modules\Series\Models\Episode;
use App\Modules\Series\Models\Watch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

final class WatchController extends Controller
{
    public function store(Request $request, Episode $episode, RecordWatch $action): RedirectResponse
    {
        $data = $request->validate([
            'precision' => ['required', 'in:date,month,year,ever'],
            'watched_date' => ['nullable', 'string'],
        ]);

        $precision = $data['precision'];
        $raw = $data['watched_date'] ?? null;

        $date = match ($precision) {
            'date' => $raw !== null ? Carbon::parse($raw) : null,
            'month' => $raw !== null ? Carbon::createFromFormat('Y-m', $raw) : null,
            'year' => $raw !== null ? Carbon::createFromDate((int) $raw, 1, 1) : null,
            default => null,
        };

        $action->execute($episode, $precision, $date);

        return redirect()->back()->withFragment('episode-'.$episode->id);
    }

    public function destroy(Watch $watch): RedirectResponse
    {
        $watch->load('episode');
        $watch->delete();

        return redirect()->back()->withFragment('episode-'.$watch->episode->id);
    }
}
