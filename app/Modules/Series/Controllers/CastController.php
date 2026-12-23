<?php

declare(strict_types=1);

namespace App\Modules\Series\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Series\Models\CastMember;
use Illuminate\View\View;

final class CastController extends Controller
{
    public function show(int $person): View
    {
        $appearances = CastMember::where('tmdb_person_id', $person)
            ->with('show')
            ->orderByDesc('episode_count')
            ->get();

        abort_if($appearances->isEmpty(), 404);

        $representative = $appearances->first();

        return view('series.cast.show', compact('appearances', 'representative'));
    }
}
