<?php

declare(strict_types=1);

namespace App\Modules\Series\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Series\Actions\ParseNetflixImport;
use App\Modules\Series\Models\NetflixImportRow;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class NetflixImportController extends Controller
{
    public function index(): View|RedirectResponse
    {
        if (NetflixImportRow::exists()) {
            return redirect()->route('series.netflix-import.review');
        }

        return view('series.netflix-import.index');
    }

    public function store(Request $request, ParseNetflixImport $action): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls', 'max:10240'],
        ]);

        $count = $action->execute($request->file('file'));

        return redirect()->route('series.netflix-import.review')
            ->with('import_count', $count);
    }

    public function review(): View
    {
        $rows = NetflixImportRow::orderBy('show_name')
            ->orderBy('season_number')
            ->orderBy('watched_on')
            ->get();

        $grouped = $rows->groupBy('show_name')
            ->map(fn ($showRows) => $showRows->groupBy('season_number'));

        // Per show: are all rows done?
        $showDone = $rows->groupBy('show_name')
            ->map(fn ($showRows) => $showRows->every(fn ($r) => $r->is_done));

        return view('series.netflix-import.review', [
            'grouped' => $grouped,
            'showDone' => $showDone,
            'total' => $rows->count(),
        ]);
    }

    public function toggleShow(Request $request): JsonResponse
    {
        $showName = $request->string('show_name')->toString();

        $allDone = ! NetflixImportRow::where('show_name', $showName)
            ->where('is_done', false)
            ->exists();

        NetflixImportRow::where('show_name', $showName)
            ->update(['is_done' => ! $allDone]);

        return response()->json(['is_done' => ! $allDone]);
    }

    public function destroy(): RedirectResponse
    {
        NetflixImportRow::truncate();

        return redirect()->route('series.netflix-import.index');
    }
}
