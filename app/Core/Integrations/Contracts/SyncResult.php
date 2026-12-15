<?php

declare(strict_types=1);

namespace App\Core\Integrations\Contracts;

/**
 * Result returned by a sync handler after completing a sync run.
 *
 * Contains counts and the next cursor. Never contains domain models.
 * Core advances the cursor only after receiving a successful result.
 */
final readonly class SyncResult
{
    public function __construct(
        public int $imported,
        public int $updated,
        public int $skipped,
        public ?string $nextCursor,
    ) {}

    public static function empty(): self
    {
        return new self(0, 0, 0, null);
    }
}
