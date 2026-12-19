<?php

declare(strict_types=1);

namespace Checkslip\Model;

use Checkslip\Enum\OrderStatus;
use Checkslip\Enum\PaymentMethod;
use Checkslip\Internal\Arr;
use Checkslip\Internal\Enums;

/**
 * A credit purchase.
 */
final class Order
{
    public function __construct(
        public readonly string $id,
        public readonly OrderStatus|string $status,
        public readonly string $packageCode,
        public readonly string $packageNameTh,
        public readonly int $credits,
        public readonly Money $amount,
        /**
         * The VAT already inside $amount, fixed when the order was made and not
         * changed by a later rate change. Do not add it to $amount: $amount is
         * what the order asks for. It is null when the order carries no VAT.
         */
        public readonly ?Money $vat,
        public readonly PaymentMethod|string|null $paymentMethod,
        public readonly ?string $receiptId,
        public readonly \DateTimeImmutable $createdAt,
        public readonly ?\DateTimeImmutable $paidAt,
        public readonly ?\DateTimeImmutable $cancelledAt,
        /** True when the payment page closed but the money has not arrived yet. */
        public readonly bool $confirming,
        public readonly ?string $reviewReason,
        /**
         * The order's code for people (ORD-XXXXX-XXXXX), to show and to look
         * the order up instead of $id. Its last character is a check: one wrong
         * character finds nothing rather than a guess.
         */
        public readonly string $code = '',
        /**
         * The campaign discount or discount code already taken off this order's
         * $amount, fixed when the order was made. A code that takes a fixed
         * amount off has no $percent. It is null when the order has no
         * discount.
         */
        public readonly ?Discount $discount = null,
    ) {}

    /**
     * @param array<string, mixed> $d
     */
    public static function fromArray(array $d): self
    {
        return new self(
            Arr::str($d, 'id'),
            Enums::of(OrderStatus::class, Arr::str($d, 'status')),
            Arr::str($d, 'package_code'),
            Arr::str($d, 'package_name_th'),
            Arr::int($d, 'credits'),
            Money::fromArray(Arr::obj($d, 'amount')),
            ($vat = Arr::objOrNull($d, 'vat')) !== null ? Money::fromArray($vat) : null,
            Enums::ofNullable(PaymentMethod::class, Arr::strOrNull($d, 'payment_method')),
            Arr::strOrNull($d, 'receipt_id'),
            Arr::date($d, 'created_at'),
            Arr::dateOrNull($d, 'paid_at'),
            Arr::dateOrNull($d, 'cancelled_at'),
            Arr::boolOrNull($d, 'confirming') ?? false,
            Arr::strOrNull($d, 'review_reason'),
            Arr::strOrNull($d, 'code') ?? '',
            Discount::fromNullable(Arr::objOrNull($d, 'discount')),
        );
    }
}
