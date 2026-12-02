<?php

declare(strict_types=1);

namespace Checkslip\Model;

use Checkslip\Internal\Arr;

/**
 * The check in your account that first found this transfer.
 */
final class DuplicateOf
{
    public function __construct(
        public readonly string $requestId,
        public readonly \DateTimeImmutable $checkedAt,
        /**
         * The lookup's code for people (CHK-XXXXX-XXXXX), to show and to open
         * the lookup instead of requestId. Its last character is a check: one
         * wrong character finds nothing and never opens a different lookup.
         * The exceptions are I and L, read as 1, and O, read as 0 (a real code
         * has none of those, nor U).
         *
         * It is null once that first lookup is past your history.
         */
        public readonly ?string $code = null,
    ) {}

    /**
     * @param array<string, mixed> $d
     */
    public static function fromArray(array $d): self
    {
        return new self(
            Arr::str($d, 'request_id'),
            Arr::date($d, 'checked_at'),
            Arr::strOrNull($d, 'code'),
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
