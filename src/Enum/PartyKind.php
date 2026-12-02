<?php

declare(strict_types=1);

namespace Checkslip\Enum;

/**
 * Where one side's money is held: BANK_ACCOUNT a bank account, WALLET a
 * wallet. For WALLET, bank is null, wallet is set, the names are null,
 * account is the last 4 digits of the wallet's phone number, and
 * account_masked is that number partly masked. We may add new words: when
 * your code meets one it does not know, do not assume bank or wallet is set.
 */
enum PartyKind: string
{
    case BankAccount = 'BANK_ACCOUNT';
    case Wallet = 'WALLET';
}
