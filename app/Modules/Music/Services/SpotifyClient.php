<?php

declare(strict_types=1);

namespace App\Modules\Music\Services;

use App\Modules\Music\Models\Credential;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use RuntimeException;

final class SpotifyClient
{
    private const API_BASE = 'https://api.spotify.com/v1';

    private const AUTH_URL = 'https://accounts.spotify.com/authorize';

    private const TOKEN_URL = 'https://accounts.spotify.com/api/token';

    private const SCOPE = 'user-read-recently-played';

    public function authRedirectUrl(string $state): string
    {
        return self::AUTH_URL.'?'.http_build_query([
            'client_id' => config('services.spotify.client_id'),
            'response_type' => 'code',
            'redirect_uri' => route('music.auth.callback'),
            'scope' => self::SCOPE,
            'state' => $state,
        ]);
    }

    public function exchangeCode(string $code): Credential
    {
        $response = Http::asForm()
            ->withBasicAuth(
                (string) config('services.spotify.client_id'),
                (string) config('services.spotify.client_secret'),
            )
            ->post(self::TOKEN_URL, [
                'grant_type' => 'authorization_code',
                'code' => $code,
                'redirect_uri' => route('music.auth.callback'),
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Spotify token exchange failed: '.$response->body());
        }

        $data = $response->json();

        return Credential::updateOrCreate(
            ['id' => 1],
            [
                'access_token' => $data['access_token'],
                'refresh_token' => $data['refresh_token'],
                'expires_at' => Carbon::now()->addSeconds($data['expires_in']),
            ],
        );
    }

    /**
     * @param  list<string>  $ids  Spotify track IDs (max 50 per call)
     * @return list<array<string, mixed>>
     */
    public function tracks(array $ids): array
    {
        if (empty($ids)) {
            return [];
        }

        $response = $this->get('/tracks', ['ids' => implode(',', $ids)]);

        return $response->json('tracks', []);
    }

    /**
     * @param  list<string>  $ids  Spotify artist IDs (max 50 per call)
     * @return list<array<string, mixed>>
     */
    public function artists(array $ids): array
    {
        if (empty($ids)) {
            return [];
        }

        $response = $this->get('/artists', ['ids' => implode(',', $ids)]);

        return $response->json('artists', []);
    }

    /** @return list<array<string, mixed>> */
    public function recentlyPlayed(): array
    {
        $response = $this->get('/me/player/recently-played', ['limit' => 50]);

        return $response->json('items', []);
    }

    /**
     * GET wrapper that retries up to 3 times on 429, sleeping for Retry-After seconds.
     *
     * @param  array<string, mixed>  $query
     */
    private function get(string $path, array $query = []): Response
    {
        $response = null;

        for ($attempt = 0; $attempt < 3; $attempt++) {
            $response = $this->authedRequest()->get(self::API_BASE.$path, $query);

            if ($response->status() !== 429) {
                break;
            }

            $wait = max(1, (int) $response->header('Retry-After'));
            sleep($wait);
        }

        /** @var Response $response */
        if (! $response->successful()) {
            throw new RuntimeException("Spotify request to {$path} failed: ".$response->body());
        }

        return $response;
    }

    private function authedRequest(): PendingRequest
    {
        $credential = Credential::firstOrFail();

        if ($credential->isExpired()) {
            $credential = $this->refreshTokens($credential);
        }

        return Http::withToken($credential->access_token);
    }

    private function refreshTokens(Credential $credential): Credential
    {
        $response = Http::asForm()
            ->withBasicAuth(
                (string) config('services.spotify.client_id'),
                (string) config('services.spotify.client_secret'),
            )
            ->post(self::TOKEN_URL, [
                'grant_type' => 'refresh_token',
                'refresh_token' => $credential->refresh_token,
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Spotify token refresh failed: '.$response->body());
        }

        $data = $response->json();

        $credential->update([
            'access_token' => $data['access_token'],
            'expires_at' => Carbon::now()->addSeconds($data['expires_in']),
        ]);

        return $credential->fresh();
    }
}
