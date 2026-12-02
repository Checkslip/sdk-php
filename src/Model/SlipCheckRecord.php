<?php

declare(strict_types=1);

namespace Checkslip\Model;

use Checkslip\Enum\Channel;
use Checkslip\Enum\FreeReason;
use Checkslip\Enum\Outcome;
use Checkslip\Internal\Arr;
use Checkslip\Internal\Enums;

/**
 * One past lookup from the history (GET /api/slips).
 *
 * Unlike {@see SlipCheck}, the outcome here can also be a failed lookup such
 * as INVALID_QR or UNAVAILABLE, and $slip is null when there was no transfer to show.
 */
final class SlipCheckRecord
{
    public function __construct(
        public readonly string $requestId,
        public readonly Outcome|string $outcome,
        public readonly \DateTimeImmutable $checkedAt,
        public readonly Channel|string $channel,
        public readonly ?string $apiKeyId = null,
        /** HTTP status the lookup answered with. */
        public readonly ?int $status = null,
        public readonly Slip|SlipSummary|null $slip = null,
        public readonly ?DuplicateOf $duplicateOf = null,
        public readonly ?string $clientReference = null,
        /** True once the credit for this lookup is settled. Null while it is not known yet. */
        public readonly ?bool $chargeConfirmed = null,
        /** True when the lookup used a credit. Null while it is not settled. */
        public readonly ?bool $charged = null,
        public readonly FreeReason|string|null $freeReason = null,
        /**
         * The lookup's code for people (CHK-XXXXX-XXXXX), to show and to open
         * the lookup instead of requestId. Its last character is a check: one
         * wrong character finds nothing and never opens a different lookup.
         * The exceptions are I and L, read as 1, and O, read as 0 (a real code
         * has none of those, nor U).
         *
         * The API always sends it, and fromArray() demands it. The default is
         * only here so that adding the field did not renumber every argument
         * after it.
         */
        public readonly string $code = '',
        // Three fields the API no longer sends here are left out, and two of
        // them are left unnamed: they have no x-public anywhere in the
        // contract, so they are internal names. The third, checked_elsewhere,
        // lives on the webhook payload alone.
    ) {}

    /**
     * @param array<string, mixed> $d
     */
    public static function fromArray(array $d): self
    {
        $slip = Arr::objOrNull($d, 'slip');

        return new self(
            Arr::str($d, 'request_id'),
            Enums::of(Outcome::class, Arr::str($d, 'outcome')),
            Arr::date($d, 'checked_at'),
            Enums::of(Channel::class, Arr::str($d, 'channel')),
            Arr::strOrNull($d, 'api_key_id'),
            Arr::intOrNull($d, 'status'),
            $slip !== null ? Slip::fromEither($slip) : null,
            DuplicateOf::fromNullable(Arr::objOrNull($d, 'duplicate_of')),
            Arr::strOrNull($d, 'client_reference'),
            Arr::boolOrNull($d, 'charge_confirmed'),
            Arr::boolOrNull($d, 'charged'),
            Enums::ofNullable(FreeReason::class, Arr::strOrNull($d, 'free_reason')),
            Arr::str($d, 'code'),
        );
    }
}
