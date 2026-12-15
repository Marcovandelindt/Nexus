<?php

declare(strict_types=1);

namespace App\Core\Integrations\Contracts;

/**
 * Context passed to a sync handler during a sync run.
 *
 * Carries stream identity, the current cursor, and scoped connection access.
 * Never exposes raw credentials or unscoped connection internals.
 */
final readonly class SyncContext
{
    public function __construct(
        public string $streamId,
        public string $connectionId,
        public string $providerKey,
        public ?string $cursor,
    ) {}
}
