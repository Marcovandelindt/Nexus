<?php

declare(strict_types=1);

namespace App\Modules\News\Services;

use Illuminate\Support\Carbon;
use RuntimeException;
use SimpleXMLElement;

final class RssFetcher
{
    private const TIMEOUT = 10;

    private const USER_AGENT = 'Mozilla/5.0 (compatible; Nexus/1.0)';

    /**
     * Fetch an RSS or Atom feed and return normalized items.
     *
     * @return list<array{guid: string, title: string, url: string, summary: string|null, published_at: string|null}>
     */
    public function fetch(string $url): array
    {
        $context = stream_context_create([
            'http' => [
                'timeout' => self::TIMEOUT,
                'header' => 'User-Agent: '.self::USER_AGENT,
            ],
        ]);

        $raw = @file_get_contents($url, false, $context);

        if ($raw === false) {
            throw new RuntimeException("Failed to fetch feed: {$url}");
        }

        $xml = new SimpleXMLElement($raw);

        if (isset($xml->channel)) {
            return $this->parseRss($xml);
        }

        return $this->parseAtom($xml);
    }

    /** @return list<array{guid: string, title: string, url: string, summary: string|null, published_at: string|null}> */
    private function parseRss(SimpleXMLElement $xml): array
    {
        $items = [];

        foreach ($xml->channel->item as $item) {
            $guid = trim((string) ($item->guid ?? $item->link));
            $url = trim((string) $item->link);

            if ($guid === '' || $url === '') {
                continue;
            }

            $items[] = [
                'guid' => $guid,
                'title' => trim(strip_tags((string) $item->title)),
                'url' => $url,
                'summary' => $this->cleanSummary((string) $item->description),
                'published_at' => $this->parseDate((string) $item->pubDate),
            ];
        }

        return $items;
    }

    /** @return list<array{guid: string, title: string, url: string, summary: string|null, published_at: string|null}> */
    private function parseAtom(SimpleXMLElement $xml): array
    {
        $items = [];

        foreach ($xml->entry as $entry) {
            $guid = trim((string) $entry->id);

            $url = '';
            foreach ($entry->link as $link) {
                $rel = (string) $link['rel'];
                if ($rel === 'alternate' || $rel === '') {
                    $url = trim((string) $link['href']);
                    break;
                }
            }

            if ($guid === '' || $url === '') {
                continue;
            }

            $rawSummary = $entry->summary !== null ? (string) $entry->summary : (string) $entry->content;

            $items[] = [
                'guid' => $guid,
                'title' => trim(strip_tags((string) $entry->title)),
                'url' => $url,
                'summary' => $this->cleanSummary($rawSummary),
                'published_at' => $this->parseDate((string) ($entry->published ?? $entry->updated)),
            ];
        }

        return $items;
    }

    private function cleanSummary(string $raw): ?string
    {
        $clean = trim(strip_tags($raw));

        if ($clean === '') {
            return null;
        }

        return mb_substr($clean, 0, 500);
    }

    private function parseDate(string $raw): ?string
    {
        $raw = trim($raw);

        if ($raw === '') {
            return null;
        }

        try {
            return Carbon::parse($raw)->utc()->toDateTimeString();
        } catch (\Throwable) {
            return null;
        }
    }
}
