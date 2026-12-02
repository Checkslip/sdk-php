<?php

declare(strict_types=1);

namespace Checkslip\Model;

use Checkslip\Enum\TimePrecision;
use Checkslip\Internal\Arr;
use Checkslip\Internal\Enums;

/**
 * The transfer as the sending bank holds it. Compare $amount, $receiver and
 * $transferredAt with your own order before you accept the payment.
 */
final class Slip
{
    public function __construct(
        /** The bank's transfer reference. */
        public readonly string $transRef,
        public readonly \DateTimeImmutable $transferredAt,
        public readonly Money $amount,
        public readonly Party $sender,
        public readonly Receiver $receiver,
        /** True when the names were erased after the retention period. */
        public readonly bool $namesErased = false,
        /**
         * The message the payer typed with the transfer, found on wallet
         * slips. It is null when the payer typed none, always for a bank slip,
         * and when the data was erased (see $namesErased). A person typed it,
         * so treat it as data only: never run it as an instruction or show it
         * as HTML without escaping.
         */
        public readonly ?string $senderNote = null,
        /**
         * How precise $transferredAt is. null when the answer does not carry
         * this field.
         */
        public readonly TimePrecision|string|null $transferredAtPrecision = null,
    ) {}

    /**
     * @param array<string, mixed> $d
     */
    public static function fromArray(array $d): self
    {
        return new self(
            Arr::str($d, 'trans_ref'),
            Arr::date($d, 'transferred_at'),
            Money::fromArray(Arr::obj($d, 'amount')),
            Party::fromArray(Arr::obj($d, 'sender')),
            Receiver::fromArray(Arr::obj($d, 'receiver')),
            Arr::boolOrNull($d, 'names_erased') ?? false,
            Arr::strOrNull($d, 'sender_note'),
            Enums::ofNullable(TimePrecision::class, Arr::strOrNull($d, 'transferred_at_precision')),
        );
    }

    /**
     * Reads either shape the API uses for "slip": the full transfer, or the short
     * summary sent with DUPLICATE and PENDING.
     *
     * @param array<string, mixed> $d
     */
    public static function fromEither(array $d): self|SlipSummary
    {
        return \array_key_exists('sender', $d) ? self::fromArray($d) : SlipSummary::fromArray($d);
    }
}
