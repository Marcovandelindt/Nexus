<?php

declare(strict_types=1);

namespace App\Core\Timeline\Contracts;

use App\Shared\ValueObjects\EntityReference;
use DateTimeImmutable;

/**
 * Minimal read projection for a single timeline event.
 *
 * title and summary_metadata are for display only — not domain truth.
 * Store the minimum needed for timeline queries; domain records are authoritative.
 */
final readonly class TimelineEntry
{
    /**
     * @param  array<string, mixed>  $summaryMetadata
     */
    public function __construct(
        public EntityReference $ref,
        public string $occurrenceKey,
        public string $eventType,
        public DateTimeImmutable $occurredAt,
        public string $title,
        public ?DateTimeImmutable $endedAt = null,
        public array $summaryMetadata = [],
    ) {}
}
