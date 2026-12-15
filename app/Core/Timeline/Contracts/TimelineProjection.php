<?php

declare(strict_types=1);

namespace App\Core\Timeline\Contracts;

use App\Shared\ValueObjects\EntityReference;

/**
 * Contract for modules to publish timeline entries to Core's projection.
 *
 * Modules call this after committing domain records. Use idempotent upserts
 * keyed on (module, entity_type, entity_id, occurrence_key) to handle
 * late arrivals and corrections safely.
 */
interface TimelineProjection
{
    public function upsert(TimelineEntry $entry): void;

    /**
     * @param  list<TimelineEntry>  $entries
     */
    public function upsertMany(array $entries): void;

    public function removeForEntity(EntityReference $ref): void;
}
