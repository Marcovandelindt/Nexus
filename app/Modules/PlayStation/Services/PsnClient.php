<?php

declare(strict_types=1);

namespace App\Modules\PlayStation\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

final class PsnClient
{
    private const AUTHORIZE_URL = 'https://ca.account.sony.com/api/authz/v3/oauth/authorize';

    private const TOKEN_URL = 'https://ca.account.sony.com/api/authz/v3/oauth/token';

    private const TROPHY_V1 = 'https://m.np.playstation.com/api/trophy/v1';

    private const TROPHY_V2 = 'https://m.np.playstation.com/api/trophy/v2';

    private string $accessToken;

    public function __construct(string $npsso)
    {
        $this->accessToken = $this->exchangeNpsso($npsso);
    }

    private function exchangeNpsso(string $npsso): string
    {
        $clientId = (string) config('services.psn.client_id');
        $clientSecret = (string) config('services.psn.client_secret');
        $redirectUri = (string) config('services.psn.redirect_uri');

        // Step 1: exchange NPSSO cookie for a one-time authorization code.
        $authorizeResponse = Http::withHeaders([
            'Cookie' => 'npsso='.trim($npsso),
            'User-Agent' => 'com.sony.snei.np.android.sso.share.oauth.versa.USER_AGENT',
            'Accept-Language' => 'en-US,en;q=0.9',
        ])
            ->withoutRedirecting()
            ->timeout(15)
            ->get(self::AUTHORIZE_URL, [
                'access_type' => 'offline',
                'client_id' => $clientId,
                'redirect_uri' => $redirectUri,
                'response_type' => 'code',
                'scope' => 'psn:mobile.v2.core psn:clientapp',
            ]);

        $location = $authorizeResponse->header('Location') ?: '';

        if (! preg_match('/[?&]code=([^&]+)/', $location, $m)) {
            throw new RuntimeException(
                'Failed to get PSN authorization code. '
                .'Status: '.$authorizeResponse->status().'. '
                .'Location: '.($location ?: '(none)').'. '
                .'Body: '.substr($authorizeResponse->body(), 0, 300)
            );
        }

        // Step 2: exchange the authorization code for an access token.
        $tokenResponse = Http::withBasicAuth($clientId, $clientSecret)
            ->asForm()
            ->timeout(15)
            ->post(self::TOKEN_URL, [
                'grant_type' => 'authorization_code',
                'code' => $m[1],
                'redirect_uri' => $redirectUri,
            ]);

        $token = $tokenResponse->json('access_token');

        if (! is_string($token) || $token === '') {
            throw new RuntimeException('Failed to obtain PSN access token. Response: '.$tokenResponse->body());
        }

        return $token;
    }

    /**
     * Fetches all trophy-entitled titles for the authenticated user (paginated).
     *
     * @return list<array<string, mixed>>
     */
    public function fetchUserTitles(): array
    {
        $all = [];
        $offset = 0;
        $limit = 100;

        do {
            $response = Http::withToken($this->accessToken)
                ->timeout(15)
                ->get(self::TROPHY_V1.'/users/me/titles', [
                    'limit' => $limit,
                    'offset' => $offset,
                ]);

            if ($response->failed()) {
                break;
            }

            $page = $response->json('titles', []);
            $all = array_merge($all, $page);
            $offset += count($page);
        } while (count($page) === $limit);

        return $all;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function fetchTrophyDefinitions(string $npCommunicationId, string $npServiceName = 'trophy'): array
    {
        $url = sprintf('%s/npCommunicationIds/%s/trophyGroups/all/trophies', self::TROPHY_V1, $npCommunicationId);

        $response = Http::withToken($this->accessToken)
            ->timeout(15)
            ->get($url, ['npServiceName' => $npServiceName]);

        if ($response->failed()) {
            throw new RuntimeException('Failed to fetch trophy definitions: '.$response->body());
        }

        return $response->json('trophies', []);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function fetchEarnedTrophies(string $npCommunicationId, string $npServiceName = 'trophy'): array
    {
        $url = sprintf('%s/users/me/npCommunicationIds/%s/trophyGroups/all/trophies', self::TROPHY_V2, $npCommunicationId);

        $response = Http::withToken($this->accessToken)
            ->timeout(15)
            ->get($url, ['npServiceName' => $npServiceName]);

        if ($response->failed()) {
            throw new RuntimeException('Failed to fetch earned trophies: '.$response->body());
        }

        return $response->json('trophies', []);
    }
}
