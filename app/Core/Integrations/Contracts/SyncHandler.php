<?php

declare(strict_types=1);

namespace App\Core\Integrations\Contracts;

/**
 * Contract for domain-owned sync handlers.
 *
 * Implementations are registered by module ServiceProviders and resolved
 * by Core's SyncOrchestrator via the registered stream key.
 *
 * The handler is responsible for fetching, normalizing, and durably
 * persisting domain records before returning a result. Core advances
 * the cursor only after success; replay after a crash must be safe
 * through idempotent writes.
 */
interface SyncHandler
{
    public function sync(SyncContext $context): SyncResult;
}
