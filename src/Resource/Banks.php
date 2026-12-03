<?php

declare(strict_types=1);

namespace Checkslip\Resource;

use Checkslip\Internal\Arr;
use Checkslip\Model\SupportedBank;
use Checkslip\Model\SupportedWallet;

final class Banks extends AbstractResource
{
    /**
     * The banks Checkslip can look transfers up with. Needs no API key scope.
     *
     * The response also carries the wallets we can look up; read them with
     * wallets().
     *
     * @return list<SupportedBank>
     */
    public function list(): array
    {
        return array_map(SupportedBank::fromArray(...), Arr::objects($this->fetch('/api/banks'), 'items'));
    }

    /**
     * The wallets whose transfers we can look up, listed apart from the
     * banks. Needs no API key scope.
     *
     * For a wallet, only a transfer from one wallet to another is looked up;
     * a wallet slip of any other kind answers INVALID_QR.
     *
     * An empty list means no wallet can be looked up.
     *
     * @return list<SupportedWallet>
     */
    public function wallets(): array
    {
        // Arr::objects reads a missing key as an empty list, and that is the
        // behaviour wanted here rather than an error: the field is optional
        // in the contract, this SDK ships only after the deploy that added
        // it, so to a customer "absent" and "none" are the same answer. If
        // the field ever becomes conditional — per package, say — then "An
        // empty list means no wallet can be looked up" above stops being true
        // and has to change with it.
        return array_map(SupportedWallet::fromArray(...), Arr::objects($this->fetch('/api/banks'), 'wallets'));
    }
}
