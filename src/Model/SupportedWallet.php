<?php

declare(strict_types=1);

namespace Checkslip\Model;

use Checkslip\Internal\Arr;

/**
 * A wallet Checkslip can look transfers up with.
 */
final class SupportedWallet
{
    public function __construct(
        public readonly string $code,
        public readonly string $nameTh,
        public readonly string $nameEn,
        public readonly \DateTimeImmutable $supportedSince,
        /**
         * How many days back this wallet answers lookups. It is null when
         * that has not been measured for this wallet, which is not the same
         * as zero days.
         */
        public readonly ?int $lookbackDays,
    ) {}

    /**
     * @param array<string, mixed> $d
     */
    public static function fromArray(array $d): self
    {
        return new self(
            Arr::str($d, 'code'),
            Arr::str($d, 'name_th'),
            Arr::str($d, 'name_en'),
            Arr::date($d, 'supported_since'),
            Arr::intOrNull($d, 'lookback_days'),
        );
    }
}
