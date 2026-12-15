<?php

declare(strict_types=1);

namespace App\Core\Integrations\Contracts;

/**
 * Core-owned orchestration entry point for integration syncs.
 *
 * Resolves the registered handler for the given stream, acquires a lock,
 * loads connection credentials, and tracks the sync run. Only Core
 * owns this implementation; modules call it, never implement it.
 */
interface SyncOrchestrator
{
    public function run(string $streamId): void;
}
