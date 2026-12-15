<?php

declare(strict_types=1);

namespace App\Shared\ValueObjects;

use InvalidArgumentException;
use Stringable;

/**
 * Immutable cross-domain entity reference.
 *
 * Canonical format: module:type:ulid
 * Example: music:play:01arz3ndektsv4rrffq69g5fav
 *
 * Module and type are stable lowercase identifiers, independent of PHP classes
 * and table names. ULIDs are stored and compared in lowercase.
 */
final readonly class EntityReference implements Stringable
{
    private const PATTERN = '/^[a-z][a-z0-9_]*$/';

    public function __construct(
        public string $module,
        public string $type,
        public string $id,
    ) {
        self::assertKey($module, 'module');
        self::assertKey($type, 'type');
        self::assertUlid($id);
    }

    public static function fromString(string $value): self
    {
        $parts = explode(':', $value);

        if (count($parts) !== 3) {
            throw new InvalidArgumentException(
                "Invalid EntityReference format '{$value}'. Expected 'module:type:ulid'."
            );
        }

        return new self($parts[0], $parts[1], strtolower($parts[2]));
    }

    public function __toString(): string
    {
        return "{$this->module}:{$this->type}:{$this->id}";
    }

    public function equals(self $other): bool
    {
        return $this->module === $other->module
            && $this->type === $other->type
            && $this->id === $other->id;
    }

    private static function assertKey(string $value, string $field): void
    {
        if ($value === '' || ! preg_match(self::PATTERN, $value)) {
            throw new InvalidArgumentException(
                "EntityReference {$field} must be a non-empty lowercase identifier (a-z, 0-9, underscore), got '{$value}'."
            );
        }
    }

    private static function assertUlid(string $value): void
    {
        if (! preg_match('/^[0-9a-z]{26}$/', $value)) {
            throw new InvalidArgumentException(
                "EntityReference id must be a valid lowercase ULID (26 chars, 0-9a-z), got '{$value}'."
            );
        }
    }
}
