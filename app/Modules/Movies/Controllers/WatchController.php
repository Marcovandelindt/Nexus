<?php

declare(strict_types=1);

namespace App\Modules\Movies\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Movies\Models\Movie;
use App\Modules\Movies\Models\Watch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

final class WatchController extends Controller
{
    public function store(Request $request, Movie $movie): RedirectResponse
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

        $movie->watches()->create([
            'precision' => $precision,
            'watched_date' => $date,
        ]);

        return redirect()->back();
    }

    public function destroy(Watch $watch): RedirectResponse
    {
        $watch->delete();

        return redirect()->back();
    }
}
