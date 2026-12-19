<?php

declare(strict_types=1);

namespace Checkslip\Model;

use Checkslip\Internal\Arr;

/**
 * A campaign discount or discount code taken off an order.
 *
 * The discount is fixed when the order is made, so a later change to the
 * campaign or the code does not move it.
 *
 * Do not take it off $amount again: $amount is what the order asks for.
 */
final class Discount
{
    public function __construct(
        /**
         * The id of the campaign discount or discount code this order used.
         * Orders that used the same discount carry the same id.
         */
        public readonly string $id,
        /**
         * The percent taken off the price on sale when the order was made. It
         * is null when the discount is a code of a fixed amount.
         */
        public readonly ?int $percent,
        /** How much less than the price on sale at that time the order asks for. */
        public readonly Money $amount,
        /**
         * The discount code this order used, in upper case. It is null when the
         * discount is a campaign discount.
         */
        public readonly ?string $code = null,
    ) {}

    /**
     * @param array<string, mixed> $d
     */
    public static function fromArray(array $d): self
    {
        return new self(
            Arr::str($d, 'id'),
            Arr::intOrNull($d, 'percent'),
            Money::fromArray(Arr::obj($d, 'amount')),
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
