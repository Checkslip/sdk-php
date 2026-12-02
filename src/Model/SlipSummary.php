<?php

declare(strict_types=1);

namespace Checkslip\Model;

use Checkslip\Enum\PartyKind;
use Checkslip\Internal\Arr;
use Checkslip\Internal\Enums;

/**
 * The short form of a slip, sent when the full transfer is not returned
 * (DUPLICATE, PENDING). Only the reference and the sending bank are certain.
 */
final class SlipSummary
{
    public function __construct(
        public readonly string $transRef,
        /**
         * The sending bank, as read from the QR. It is null when the kind is
         * WALLET, so read $senderWallet then. Have your code check $kind
         * before reading this field.
         */
        public readonly ?Bank $senderBank,
        public readonly ?Bank $receiverBank = null,
        public readonly ?\DateTimeImmutable $transferredAt = null,
        public readonly ?Money $amount = null,
        /**
         * Where the sender's money is held. Every answer carries it; the
         * type still allows null so that code building a SlipSummary itself
         * keeps working.
         *
         * Read $senderBank and $senderWallet and use whichever one is set: a
         * kind your code does not know means neither is.
         */
        public readonly PartyKind|string|null $kind = null,
        /**
         * The sending wallet, as read from the QR, present only when the kind
         * is WALLET. It is null for a bank slip.
         */
        public readonly ?Wallet $senderWallet = null,
    ) {}

    /**
     * @param array<string, mixed> $d
     */
    public static function fromArray(array $d): self
    {
        $sender = Arr::objOrNull($d, 'sender_bank');
        $senderWallet = Arr::objOrNull($d, 'sender_wallet');
        $receiver = Arr::objOrNull($d, 'receiver_bank');
        $amount = Arr::objOrNull($d, 'amount');

        return new self(
            Arr::str($d, 'trans_ref'),
            $sender !== null ? Bank::fromArray($sender) : null,
            $receiver !== null ? Bank::fromArray($receiver) : null,
            Arr::dateOrNull($d, 'transferred_at'),
            $amount !== null ? Money::fromArray($amount) : null,
            Enums::ofNullable(PartyKind::class, Arr::strOrNull($d, 'kind')),
            $senderWallet !== null ? Wallet::fromArray($senderWallet) : null,
        );
    }
}
