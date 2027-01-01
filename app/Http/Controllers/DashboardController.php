<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\GetWeekTimeline;
use Illuminate\Contracts\View\View;

final class DashboardController extends Controller
{
    public function __invoke(GetWeekTimeline $timeline): View
    {
        $data = $timeline->execute();

        return view('pages.dashboard', [
            'days' => $data['days'],
            'stats' => $data['stats'],
        ]);
    }
}
