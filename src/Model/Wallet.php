<?php

declare(strict_types=1);

namespace Checkslip\Model;

use Checkslip\Internal\Arr;

/**
 * The wallet on the slip, in place of a bank when the kind is WALLET. Today it
 * is only TRUEMONEY.
 */
final class Wallet
{
    public function __construct(
        /**
         * Checkslip's own code for the wallet, for example TRUEMONEY. It is
         * not a bank code and not a bot_code. Use this value as the key when
         * you need to record which wallet it was.
         */
        public readonly string $code,
        /** The wallet's name in Thai. */
        public readonly ?string $nameTh = null,
        /** The wallet's name in English. */
        public readonly ?string $nameEn = null,
    ) {}

    /**
     * @param array<string, mixed> $d
     */
    public static function fromArray(array $d): self
    {
        return new self(
            Arr::str($d, 'code'),
            Arr::strOrNull($d, 'name_th'),
            Arr::strOrNull($d, 'name_en'),
        );
    }
}
