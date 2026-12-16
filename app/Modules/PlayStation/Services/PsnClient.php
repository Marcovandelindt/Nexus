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

    private const TROPHY_USER_AGENT = 'PlayStation/23.4.0 CFNetwork/1410.0.3 Darwin/22.6.0';

    /** @var array<string, string> */
    private const TROPHY_HEADERS = [
        'Accept' => 'application/json',
        'Accept-Language' => 'en-US',
        'User-Agent' => self::TROPHY_USER_AGENT,
    ];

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
        // RFC 3986 encoding (%20 for spaces) and manual URL construction prevent
        // Guzzle from re-encoding the query string, which breaks Sony's comparison.
        $queryString = http_build_query([
            'access_type' => 'offline',
            'client_id' => $clientId,
            'redirect_uri' => $redirectUri,
            'response_type' => 'code',
            'scope' => 'psn:mobile.v2.core psn:clientapp',
        ], '', '&', PHP_QUERY_RFC3986);

        $authorizeResponse = Http::withoutRedirecting()
            ->withHeaders([
                'Cookie' => 'npsso='.trim($npsso),
                'User-Agent' => 'com.scee.psxandroid.scearp/1.0',
                'Accept' => 'application/json',
            ])
            ->timeout(15)
            ->get(self::AUTHORIZE_URL.'?'.$queryString);

        $location = $authorizeResponse->header('Location') ?: '';

        if (! $location || ! str_contains($location, 'code=')) {
            throw new RuntimeException(
                'Failed to get PSN authorization code. '
                .'Status: '.$authorizeResponse->status().'. '
                .'Body: '.substr($authorizeResponse->body(), 0, 300)
            );
        }

        parse_str((string) parse_url($location, PHP_URL_QUERY), $params);
        $code = $params['code'] ?? null;

        if (! is_string($code) || $code === '') {
            throw new RuntimeException('PSN authorization code not found in redirect URI.');
        }

        // Step 2: exchange code for access token.
        $tokenResponse = Http::withBasicAuth($clientId, $clientSecret)
            ->withHeaders(['User-Agent' => 'com.scee.psxandroid.scearp/1.0'])
            ->asForm()
            ->timeout(15)
            ->post(self::TOKEN_URL, [
                'code' => $code,
                'grant_type' => 'authorization_code',
                'redirect_uri' => $redirectUri,
                'token_format' => 'jwt',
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
                ->withHeaders(self::TROPHY_HEADERS)
                ->timeout(15)
                ->get(self::TROPHY_V1.'/users/me/trophyTitles', [
                    'limit' => $limit,
                    'offset' => $offset,
                ]);

            if ($response->failed()) {
                break;
            }

            $page = $response->json('trophyTitles', []);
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
            ->withHeaders(self::TROPHY_HEADERS)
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
        $url = sprintf('%s/users/me/npCommunicationIds/%s/trophyGroups/all/trophies', self::TROPHY_V1, $npCommunicationId);

        $response = Http::withToken($this->accessToken)
            ->withHeaders(self::TROPHY_HEADERS)
            ->timeout(15)
            ->get($url, ['npServiceName' => $npServiceName]);

        if ($response->failed()) {
            throw new RuntimeException('Failed to fetch earned trophies: '.$response->body());
        }

        return $response->json('trophies', []);
    }
}
