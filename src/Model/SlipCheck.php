<?php

declare(strict_types=1);

namespace Checkslip\Model;

use Checkslip\Enum\Outcome;
use Checkslip\Internal\Arr;
use Checkslip\Internal\Enums;

/**
 * The result of POST /api/slips/lookup.
 *
 * $outcome says what the source had: FOUND (the transfer and its data are in
 * $slip), NOT_FOUND or DUPLICATE (your account already looked this transfer
 * up and found it, see $duplicateOf). Only FOUND uses a credit. Checkslip
 * reports what the source returned; whether to accept the payment is your call,
 * made against your own order.
 *
 * The set is open: the API can add a value here later. Treat a value your code
 * does not know as not FOUND; it does not say the transfer happened. Test for
 * FOUND, because a test written against NOT_FOUND lets a new value count as a
 * payment.
 *
 *     if ($check->outcome === Outcome::FOUND) {
 *         // the source showed the transfer
 *     }
 */
final class SlipCheck
{
    public function __construct(
        public readonly string $requestId,
        public readonly Outcome|string $outcome,
        public readonly \DateTimeImmutable $checkedAt,
        public readonly Slip|SlipSummary $slip,
        public readonly ?DuplicateOf $duplicateOf = null,
        public readonly ?string $clientReference = null,
        // latency_ms, upstream_ms and checked_elsewhere left the Checkslip
        // API, so this client does not carry them.
        /**
         * Seconds the API asked you to wait before reading the result again.
         *
         * @deprecated A lookup is answered in one call and never answers with
         * 202, so this is always null. The retry wait on a 503 UNAVAILABLE
         * error is a different value. It stays so existing code keeps
         * working.
         */
        public readonly ?int $retryAfter = null,
        /**
         * The lookup's code for people (CHK-XXXXX-XXXXX), to show and to open
         * the lookup instead of requestId. Its last character is a check: one
         * wrong character finds nothing and never opens a different lookup.
         * The exceptions are I and L, read as 1, and O, read as 0 (a real code
         * has none of those, nor U).
         *
         * The API always sends it, and fromArray() demands it. The default is
         * only here so that adding the field did not renumber every argument
         * after it, the way this constructor has grown before.
         */
        public readonly string $code = '',
    ) {}

    /**
     * @param array<string, mixed> $d
     */
    public static function fromArray(array $d, ?int $retryAfter = null): self
    {
        return new self(
            Arr::str($d, 'request_id'),
            Enums::of(Outcome::class, Arr::str($d, 'outcome')),
            Arr::date($d, 'checked_at'),
            Slip::fromEither(Arr::obj($d, 'slip')),
            DuplicateOf::fromNullable(Arr::objOrNull($d, 'duplicate_of')),
            Arr::strOrNull($d, 'client_reference'),
            $retryAfter,
            Arr::str($d, 'code'),
        );
    }

    public function isFound(): bool
    {
        return $this->outcome === Outcome::Found;
    }

    /**
     * @deprecated Always false today: no lookup is answered PENDING, so this
     * method always returns false. It stays so existing code keeps working.
     */
    public function isPending(): bool
    {
        return $this->outcome === Outcome::Pending;
    }

    public function isDuplicate(): bool
    {
        return $this->outcome === Outcome::Duplicate;
    }

    public function isNotFound(): bool
    {
        return $this->outcome === Outcome::NotFound;
    }
}
