<?php

declare(strict_types=1);

namespace App\Modules\Music\Controllers;

use App\Modules\Music\Actions\ImportStreamingHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\View\View;

final class ImportController extends Controller
{
    public function show(): View
    {
        return view('music.import');
    }

    public function store(Request $request, ImportStreamingHistory $action): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:json', 'max:51200'],
        ]);

        $count = $action->execute($request->file('file'));

        return redirect()->route('music.import.show')
            ->with('success', "Import complete — {$count} new ".($count === 1 ? 'play' : 'plays').' added.');
    }
}
