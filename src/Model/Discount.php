<?php

declare(strict_types=1);

namespace Checkslip\Model;

use Checkslip\Internal\Arr;

/**
 * A campaign discount taken off an order.
 *
 * The discount is fixed when the order is made, so a later change to the
 * campaign does not move it.
 *
 * Do not take it off $amount again: $amount is what the order asks for.
 */
final class Discount
{
    public function __construct(
        /** The discount's id, as the API sends it. */
        public readonly string $id,
        /** What share of the price on sale at that time the discount took off. */
        public readonly int $percent,
        /** How much less than the price on sale at that time the order asks for. */
        public readonly Money $amount,
    ) {}

    /**
     * @param array<string, mixed> $d
     */
    public static function fromArray(array $d): self
    {
        return new self(
            Arr::str($d, 'id'),
            Arr::int($d, 'percent'),
            Money::fromArray(Arr::obj($d, 'amount')),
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
