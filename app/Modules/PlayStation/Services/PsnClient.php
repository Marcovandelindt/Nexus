<?php

declare(strict_types=1);

namespace App\Modules\PlayStation\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

final class PsnClient
{
    private const OAUTH_URL = 'https://ca.account.sony.com/api/authz/v3/oauth/token';

    private const CLIENT_ID = '09515159-7237-4370-9b40-3806e67c0891';

    private const CLIENT_SECRET = 'UCybuzM2eJMtjjm2';

    private const TROPHY_V1 = 'https://m.np.playstation.com/api/trophy/v1';

    private const TROPHY_V2 = 'https://m.np.playstation.com/api/trophy/v2';

    private string $accessToken;

    public function __construct(string $npsso)
    {
        $this->accessToken = $this->exchangeNpsso($npsso);
    }

    private function exchangeNpsso(string $npsso): string
    {
        $response = Http::withBasicAuth(self::CLIENT_ID, self::CLIENT_SECRET)
            ->asForm()
            ->timeout(15)
            ->post(self::OAUTH_URL, [
                'grant_type' => 'sso_cookie',
                'npsso' => $npsso,
                'scope' => 'psn:mobile.v2.core psn:clientapp',
            ]);

        $token = $response->json('access_token');

        if (! is_string($token) || $token === '') {
            throw new RuntimeException('Failed to exchange NPSSO for access token. The token may be invalid or expired.');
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
