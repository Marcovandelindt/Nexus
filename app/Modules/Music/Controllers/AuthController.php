<?php

declare(strict_types=1);

namespace App\Modules\Music\Controllers;

use App\Modules\Music\Services\SpotifyClient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;

final class AuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        $state = Str::random(16);
        session(['spotify_oauth_state' => $state]);

        return redirect()->away((new SpotifyClient)->authRedirectUrl($state));
    }

    public function callback(Request $request): RedirectResponse
    {
        if ($request->query('error')) {
            return redirect()->route('music.dashboard')
                ->with('error', 'Spotify authorisation was denied.');
        }

        if ($request->query('state') !== session('spotify_oauth_state')) {
            return redirect()->route('music.dashboard')
                ->with('error', 'Invalid OAuth state. Please try again.');
        }

        (new SpotifyClient)->exchangeCode((string) $request->query('code'));

        return redirect()->route('music.dashboard')
            ->with('success', 'Spotify connected successfully.');
    }
}
