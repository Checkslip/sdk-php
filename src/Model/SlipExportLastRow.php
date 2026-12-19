<?php

declare(strict_types=1);

namespace Checkslip\Model;

use Checkslip\Internal\Arr;

/**
 * The row an export stopped after, as {@see SlipExport::$truncatedAfter} holds it.
 */
final class SlipExportLastRow
{
    public function __construct(
        /** When that lookup was made. */
        public readonly \DateTimeImmutable $checkedAt,
        /** The lookup's id, which {@see \Checkslip\Resource\Slips::get()} takes. */
        public readonly string $requestId,
    ) {}

    /**
     * @param array<string, mixed> $d
     */
    public static function fromArray(array $d): self
    {
        return new self(
            Arr::date($d, 'checked_at'),
            Arr::str($d, 'request_id'),
        );
    }

    /**
     * @param array<string, mixed>|null $d
     */
    public static function fromNullable(?array $d): ?self
    {
        return $d === null ? null : self::fromArray($d);
    }
}
