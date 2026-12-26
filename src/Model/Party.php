<?php

declare(strict_types=1);

namespace Checkslip\Model;

use Checkslip\Enum\PartyKind;
use Checkslip\Internal\Arr;
use Checkslip\Internal\Enums;

/**
 * One side of a transfer as the source returned it — the source being whoever
 * issued the slip, today a bank or a wallet. Names and the account number come
 * back partly masked, as the source returned them.
 */
final class Party
{
    public function __construct(
        /**
         * This side's bank. It is null when the kind is WALLET, because the
         * money is in a wallet, not at a bank, so have your code check $kind
         * before reading this field rather than assuming a bank is always
         * there.
         */
        public readonly ?Bank $bank,
        /**
         * Name in Thai as the source returned it, usually shortened. It is
         * null when the source sends no name in that script, when the names
         * were erased (see SlipCheck::$namesErased), and always when $kind is
         * WALLET, because a wallet slip carries no names.
         */
        public readonly ?string $nameTh,
        /**
         * Name in English as the source returned it, usually shortened. It is
         * null when the source sends no name in that script, when the names
         * were erased (see SlipCheck::$namesErased), and always when $kind is
         * WALLET, because a wallet slip carries no names.
         */
        public readonly ?string $nameEn,
        /**
         * When kind is BANK_ACCOUNT, this is the last 4 digits of the account,
         * given only when all 4 are visible. It is often null, even for an
         * ordinary bank account, because one or more of those digits are often
         * hidden. To compare with an account number you know, use
         * $accountMasked. When kind is WALLET, it is the last 4 digits of the
         * wallet's phone number; it can be null when the source sends no number.
         * For any other kind (a word your code does not know), do not read it as
         * an account number or a phone number. It can also be null when the data
         * was erased (see SlipCheck::$namesErased). Different accounts can share
         * the same last 4 digits, so do not use it on its own to identify an
         * account. When kind is WALLET these digits are the last 4 of a phone
         * number, not of an account number, so do not label them to your users
         * as an account number.
         */
        public readonly ?string $account,
        /**
         * When kind is BANK_ACCOUNT, this is the account number with most digits
         * hidden, in a fixed shape that follows the account's length:
         * xxx-x-xxxxx-x for a 10-digit account and xxx-x-xxxxx-xxx for a
         * 12-digit one. The digits you see are the ones the bank itself shows,
         * in their real places in the account number. Which digits you see, and
         * how many, can differ from one transfer to the next, for example
         * xxx-x-x1234-x or 12x-x-xx345-6, even for accounts at the same bank, so
         * do not write code that expects a bank to always show the same digits.
         * To compare it with an account number you know, remove the dashes from
         * both, check that both have the same number of digits, skip every x,
         * and compare the digits that are shown place by place. Compare the bank
         * too. If this field is null, there is no number to compare; it does not
         * mean the numbers differ. The same transfer always gives the same
         * value. It can be null when the bank shows no digit, when the number we
         * receive is not in the form of a 10-digit or 12-digit account, or when
         * the data was erased (see SlipCheck::$namesErased). Do not use it on
         * its own to identify an account.
         *
         * When kind is WALLET, this is the wallet's phone number with digits
         * hidden, in the shape xxx-xxx-xxxx, for example 087-xxx-7711; the
         * digits you see are the ones its source shows, and we never add one. It
         * is null when the source sends no number, or sends one that is not a
         * 10-digit phone number, because we never guess the missing digits. For
         * any other kind (a word your code does not know), do not read it as an
         * account number or a phone number.
         */
        public readonly ?string $accountMasked = null,
        /**
         * Where this side's money is held. Every answer carries it; the type
         * still allows null so that code building a Party itself keeps
         * working.
         *
         * Read $bank and $wallet and use whichever one is set: a kind your
         * code does not know means neither is.
         */
        public readonly PartyKind|string|null $kind = null,
        /**
         * This side's wallet, present only when the kind is WALLET. It is null
         * for a bank account.
         */
        public readonly ?Wallet $wallet = null,
    ) {}

    /**
     * @param array<string, mixed> $d
     */
    public static function fromArray(array $d): self
    {
        $bank = Arr::objOrNull($d, 'bank');
        $wallet = Arr::objOrNull($d, 'wallet');

        return new self(
            $bank !== null ? Bank::fromArray($bank) : null,
            Arr::strOrNull($d, 'name_th'),
            Arr::strOrNull($d, 'name_en'),
            Arr::strOrNull($d, 'account'),
            Arr::strOrNull($d, 'account_masked'),
            Enums::ofNullable(PartyKind::class, Arr::strOrNull($d, 'kind')),
            $wallet !== null ? Wallet::fromArray($wallet) : null,
        );
    }
}
