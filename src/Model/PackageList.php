<?php

declare(strict_types=1);

namespace Checkslip\Model;

use Checkslip\Internal\Arr;

final class PackageList
{
    /**
     * @param list<Package> $items
     */
    public function __construct(
        /** False while checkout is closed; packages still list but cannot be bought. */
        public readonly bool $checkoutOpen,
        public readonly bool $pricesIncludeVat,
        /**
         * The VAT rate in force now, in basis points: 700 is 7%, and 0 means no
         * VAT applies to any package or order yet. Use it to show the rate and to
         * tell whether VAT is in effect; read the amount to pay from each
         * package's $priceTotal instead of computing VAT yourself.
         */
        public readonly int $vatRateBp,
        public readonly array $items,
        /**
         * The `code` of the package the shop marks as recommended, for an account
         * that has no use yet; an account that has use is recommended the package
         * fitting its own year instead. null means none is set, or the code set is
         * not on sale, so that no label is shown on a package nobody can buy.
         * Always present in the response.
         */
        public readonly ?string $recommendedCode,
        /**
         * true: a purchase needs the buyer's address in the receipt details,
         * for individuals and companies alike. false: an individual does not
         * need to give an address, but a company still does. It is also false
         * when the response does not include this field.
         */
        public readonly bool $buyerAddressRequired = false,
    ) {}

    /**
     * @param array<string, mixed> $d
     */
    public static function fromArray(array $d): self
    {
        return new self(
            Arr::bool($d, 'checkout_open'),
            Arr::bool($d, 'prices_include_vat'),
            Arr::int($d, 'vat_rate_bp'),
            array_map(Package::fromArray(...), Arr::objects($d, 'items')),
            Arr::strOrNull($d, 'recommended_code'),
            Arr::boolOrNull($d, 'buyer_address_required') ?? false,
        );
    }
}
