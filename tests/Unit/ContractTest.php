<?php

declare(strict_types=1);

namespace Checkslip\Tests\Unit;

use Checkslip\Enum\CreditReason;
use Checkslip\Enum\CustomerFreeReason;
use Checkslip\Enum\EndpointDisabledReason;
use Checkslip\Enum\FreeReason;
use Checkslip\Enum\Outcome;
use Checkslip\Model\ApiRequestRecord;
use Checkslip\Model\Balance;
use Checkslip\Model\CreditEntry;
use Checkslip\Model\Endpoint;
use Checkslip\Model\Order;
use Checkslip\Model\SlipCheck;
use Checkslip\Model\UsageCounts;
use Checkslip\Resource\AbstractResource;
use Checkslip\Tests\TestCase;

/**
 * Guards the surface the four Checkslip SDKs share, so the clients cannot
 * drift apart.
 */
final class ContractTest extends TestCase
{
    /**
     * Every canonical resource.method, spelled the PHP way: 39 operations,
     * 9 listAll generators and the local webhooks.verify, plus banks.wallets,
     * which is a second reading of one of those operations rather than a
     * fortieth: GET /api/banks answers with the banks and the wallets, and
     * each method hands back one of the two lists.
     *
     * @var list<string>
     */
    private const CANONICAL = [
        'slips.lookup', 'slips.get', 'slips.list', 'slips.listAll', 'slips.counts',
        'slips.exports.create', 'slips.exports.get', 'slips.exports.downloadPart',
        'banks.list', 'banks.wallets',
        'billing.balance.get',
        'billing.info.get', 'billing.info.update',
        'billing.packages.list',
        'billing.ledger.list', 'billing.ledger.listAll',
        'billing.orders.list', 'billing.orders.listAll', 'billing.orders.get', 'billing.orders.sync',
        'billing.receipts.list', 'billing.receipts.listAll', 'billing.receipts.get',
        'usage.get',
        'audit.events.list', 'audit.events.listAll', 'audit.events.get',
        'audit.requests.list', 'audit.requests.listAll', 'audit.requests.get',
        'audit.exports.list', 'audit.exports.listAll', 'audit.exports.create',
        'audit.exports.get', 'audit.exports.download',
        'webhooks.endpoints.list', 'webhooks.endpoints.listAll', 'webhooks.endpoints.create',
        'webhooks.endpoints.get', 'webhooks.endpoints.update', 'webhooks.endpoints.delete',
        'webhooks.endpoints.recover', 'webhooks.endpoints.rotateSecret', 'webhooks.endpoints.sendTest',
        'webhooks.deliveries.list', 'webhooks.deliveries.listAll', 'webhooks.deliveries.get',
        'webhooks.deliveries.redeliver',
        'webhooks.eventTypes.list',
        'webhooks.verify',
    ];

    /**
     * Walks the client's resources and returns every public method as a
     * dotted path.
     *
     * @return list<string>
     */
    private static function walk(object $node, string $prefix, int $depth = 1): array
    {
        if ($depth > 3) {
            return [];
        }
        $found = [];
        $class = new \ReflectionClass($node);
        foreach ($class->getMethods(\ReflectionMethod::IS_PUBLIC) as $m) {
            if ($m->isConstructor() || $m->isStatic()) {
                continue;
            }
            $found[] = $prefix . $m->getName();
        }
        foreach ($class->getProperties(\ReflectionProperty::IS_PUBLIC) as $prop) {
            $value = $prop->getValue($node);
            if ($value instanceof AbstractResource) {
                $found = [...$found, ...self::walk($value, $prefix . $prop->getName() . '.', $depth + 1)];
            }
        }

        return $found;
    }

    /**
     * @return list<string>
     */
    private function surface(): array
    {
        $client = $this->client();
        $found = [];
        foreach (['slips', 'banks', 'billing', 'usage', 'audit', 'webhooks'] as $group) {
            $found = [...$found, ...self::walk($client->{$group}, $group . '.')];
        }

        return $found;
    }

    public function testTheTableHas50Names(): void
    {
        self::assertCount(50, array_unique(self::CANONICAL));
    }

    public function testEveryCanonicalMethodExists(): void
    {
        $found = $this->surface();
        self::assertNotEmpty($found, 'walked no methods at all; this check would pass vacuously');
        foreach (self::CANONICAL as $name) {
            self::assertContains($name, $found, $name);
        }
    }

    public function testNothingOutsideTheTableIsExposed(): void
    {
        $extra = array_values(array_diff($this->surface(), self::CANONICAL));
        sort($extra);
        self::assertSame([], $extra);
    }

    /**
     * The wallets the banks list carries, in both shapes the SDK can meet:
     * the field present, and the field absent. Absent is not hypothetical —
     * the route answered without it until the deploy that added it — and it
     * has to read as no wallets rather than as an error.
     */
    public function testWalletsAreReadApartFromTheBanks(): void
    {
        $this->http->addResponse(self::json(200, [
            'items' => [[
                'code' => 'KKP', 'bot_code' => '069', 'name_th' => 'a', 'name_en' => 'b',
                'supported_since' => '2026-01-01', 'landing_page' => true, 'lookback_days' => 90,
            ]],
            'wallets' => [[
                'code' => 'TRUEMONEY', 'name_th' => 'ทรูมันนี่ วอลเล็ท',
                'name_en' => 'TrueMoney Wallet', 'supported_since' => '2026-12-02',
                'lookback_days' => null,
            ]],
        ]));
        $wallets = $this->client()->banks->wallets();

        self::assertCount(1, $wallets);
        self::assertSame('TRUEMONEY', $wallets[0]->code);
        self::assertSame('TrueMoney Wallet', $wallets[0]->nameEn);
        self::assertSame('2026-12-02', $wallets[0]->supportedSince->format('Y-m-d'));
        // null means nobody has measured it, which is not zero days.
        self::assertNull($wallets[0]->lookbackDays);
    }

    public function testABanksAnswerWithoutWalletsReadsAsNone(): void
    {
        $this->http->addResponse(self::json(200, ['items' => [[
            'code' => 'KKP', 'bot_code' => '069', 'name_th' => 'a', 'name_en' => 'b',
            'supported_since' => '2026-01-01', 'landing_page' => true, 'lookback_days' => 90,
        ]]]));

        self::assertSame([], $this->client()->banks->wallets());
    }

    public function testBareItemsAreUnwrappedAndThePackageListIsNot(): void
    {
        $this->http->addResponse(self::json(200, ['items' => [[
            'code' => 'KKP', 'bot_code' => '069', 'name_th' => 'a', 'name_en' => 'b',
            'supported_since' => '2026-01-01', 'landing_page' => true, 'lookback_days' => 90,
        ]]]));
        $this->http->addResponse(self::json(200, ['items' => [['type' => 'slip.checked', 'description' => 'd', 'description_en' => 'd', 'subscribable' => true]]]));
        $this->http->addResponse(self::json(200, self::fixture('packages')));
        $client = $this->client();

        $banks = $client->banks->list();
        self::assertIsArray($banks);
        self::assertSame('KKP', $banks[0]->code);

        $types = $client->webhooks->eventTypes->list();
        self::assertIsArray($types);
        self::assertCount(1, $types);

        // The package list carries more than items, so it keeps its envelope.
        $packages = $client->billing->packages->list();
        self::assertIsBool($packages->checkoutOpen);
        self::assertIsBool($packages->pricesIncludeVat);
    }

    public function testAcceptedIsNotAnError(): void
    {
        $pending = self::fixture('lookup-found');
        $pending['outcome'] = 'PENDING';
        $this->http->addResponse(self::json(202, $pending, ['Retry-After' => '5']));

        $check = $this->client()->slips->lookup(slip: 'some-qr-text');
        self::assertSame(Outcome::Pending, $check->outcome);
        self::assertSame(5, $check->retryAfter);
    }

    public function testUnmodelledFieldsDoNotBreakDecoding(): void
    {
        // A response may carry fields the SDK does not model, including ones
        // that left the customer API. Decoding must not depend on the set.
        $without = self::fixture('lookup-found');
        $withExtras = $without + [
            'trace_id' => 't1',
            'recorded_by' => 'gw',
            'chain' => [],
            'build' => '2026.11.9',
        ];

        $a = SlipCheck::fromArray($withExtras);
        $b = SlipCheck::fromArray($without);
        self::assertEquals($a, $b);
    }

    public function testLatencyMsIsCarriedBecauseTheContractRequiresIt(): void
    {
        $record = ApiRequestRecord::fromArray([
            'request_id' => 'rq1',
            'received_at' => '2026-11-01T00:00:00Z',
            'latency_ms' => 42,
            'channel' => 'API',
            'method' => 'POST',
            'route' => '/api/slips/lookup',
            'http_status' => 200,
        ]);
        self::assertSame(42, $record->latencyMs);
    }

    public function testTheLookupCodeIsReadAndADuplicateMayHaveNone(): void
    {
        // `code` is required, so a body without it is refused rather than
        // quietly read as empty: that is the whole point of it being required.
        $found = SlipCheck::fromArray(self::fixture('lookup-found'));
        self::assertSame('CHK-7K3M9-QX2HW', $found->code);

        // DuplicateOf.code is the one that may be null, once that first lookup
        // is past the account's history.
        $dup = self::fixture('lookup-duplicate');
        self::assertSame('CHK-9B1DM-5PXC4', SlipCheck::fromArray($dup)->code);

        $duplicateOf = $dup['duplicate_of'];
        self::assertIsArray($duplicateOf);

        $dup['duplicate_of'] = $duplicateOf + ['code' => null];
        self::assertNull(SlipCheck::fromArray($dup)->duplicateOf?->code);

        unset($duplicateOf['code']);
        $dup['duplicate_of'] = $duplicateOf;
        self::assertNull(
            SlipCheck::fromArray($dup)->duplicateOf?->code,
            'an absent code reads the same as a null one',
        );
    }

    public function testAnOrderCarriesItsDiscountWithoutTakingItOffTwice(): void
    {
        $order = Order::fromArray([
            'id' => '0192d4e0-7c1a-7b3e-9f00-1a2b3c4d5e6f',
            'code' => 'ORD-7K3M9-QX2HW',
            'status' => 'PAID',
            'package_code' => 'P1000',
            'package_name_th' => 'แพ็กเกจ 1000',
            'credits' => 1000,
            'amount' => ['satang' => 90000, 'currency' => 'THB'],
            'vat' => ['satang' => 5888, 'currency' => 'THB'],
            'discount' => [
                'id' => '0192d4e0-7c1a-7b3e-9f00-1a2b3c4d5e70',
                'percent' => 10,
                'amount' => ['satang' => 10000, 'currency' => 'THB'],
            ],
            'created_at' => '2026-11-01T00:00:00Z',
        ]);

        self::assertNotNull($order->discount);
        self::assertSame(10, $order->discount->percent);
        self::assertSame(10000, $order->discount->amount->satang);
        self::assertNull($order->discount->code, 'a campaign discount carries no code');
        // The discount is already off `amount`. This assertion is here so that
        // nobody "fixes" the model by subtracting it again: 90000 is what the
        // order asks for, not 80000.
        self::assertSame(90000, $order->amount->satang);

        $noDiscount = Order::fromArray([
            'id' => '0192d4e0-7c1a-7b3e-9f00-1a2b3c4d5e6f',
            'code' => 'ORD-7K3M9-QX2HW',
            'status' => 'PAID',
            'package_code' => 'P1000',
            'package_name_th' => 'แพ็กเกจ 1000',
            'credits' => 1000,
            'amount' => ['satang' => 100000, 'currency' => 'THB'],
            'created_at' => '2026-11-01T00:00:00Z',
        ]);
        self::assertNull($noDiscount->discount);
    }

    /**
     * contracts/billing 0.82.0, live on the customer API at 2026-12-19
     * 11:36:31Z: an order bought with a discount code that takes a fixed
     * amount off carries no `percent` at all. `Arr::int` threw on that absence,
     * so reading such an order failed outright; `percent` is nullable now.
     */
    public function testAFixedAmountDiscountCodeHasNoPercent(): void
    {
        $order = Order::fromArray([
            'id' => '0192d4e0-7c1a-7b3e-9f00-1a2b3c4d5e6f',
            'code' => 'ORD-7K3M9-QX2HW',
            'status' => 'PAID',
            'package_code' => 'P1000',
            'package_name_th' => 'แพ็กเกจ 1000',
            'credits' => 1000,
            'amount' => ['satang' => 80000, 'currency' => 'THB'],
            'discount' => [
                'id' => '0192d4e0-7c1a-7b3e-9f00-1a2b3c4d5e70',
                'code' => 'EXAMPLE200',
                'amount' => ['satang' => 20000, 'currency' => 'THB'],
            ],
            'created_at' => '2026-11-01T00:00:00Z',
        ]);

        self::assertNotNull($order->discount);
        // The point of the change: absent must read as null, and must not throw.
        self::assertNull($order->discount->percent, 'a fixed-amount code sends no percent');
        self::assertSame('EXAMPLE200', $order->discount->code);
        self::assertSame(20000, $order->discount->amount->satang);
        // Still already off `amount`: 80000 is what the order asks for.
        self::assertSame(80000, $order->amount->satang);
    }

    public function testABalanceWithNoEntriesYetHasNoLastEntryId(): void
    {
        $body = [
            'account_id' => '0192d4e0-7c1a-7b3e-9f00-1a2b3c4d5e6f',
            'credits' => 0,
            'low' => true,
            'threshold' => 50,
            'threshold_basis' => null,
            'expires_at' => null,
            'updated_at' => '2026-11-01T00:00:00Z',
            'last_entry_id' => null,
        ];
        self::assertNull(Balance::fromArray($body)->lastEntryId);

        $body['last_entry_id'] = '0192d4e0-7c1a-7b3e-9f00-1a2b3c4d5e71';
        self::assertSame(
            '0192d4e0-7c1a-7b3e-9f00-1a2b3c4d5e71',
            Balance::fromArray($body)->lastEntryId,
        );
    }

    public function testLookupTakesQrTextOrAnUploadButNotNothing(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->client()->slips->lookup(slip: '   ');
    }

    /**
     * The API closed the free_reason filter to the nine reasons a customer
     * can receive, so the client offers CustomerFreeReason for it and keeps
     * the wider FreeReason for what the API sends back.
     */
    public function testTheFreeReasonFilterTakesTheReasonsACustomerReceives(): void
    {
        $this->http->addResponse(self::json(200, ['items' => [], 'next_cursor' => null]));
        $this->client()->slips->list(
            freeReason: [CustomerFreeReason::Duplicate, CustomerFreeReason::TooOld],
        );

        $query = $this->lastRequest()->getUri()->getQuery();
        self::assertStringContainsString('free_reason=DUPLICATE', $query);
        self::assertStringContainsString('free_reason=TOO_OLD', $query);

        // The three values FreeReason carries on top of these (PENDING,
        // NO_CREDIT, HOLD_EXPIRED) are not filterable, which is the point of
        // the narrower type.
        self::assertCount(9, CustomerFreeReason::cases());
        self::assertSame('OTHER', CustomerFreeReason::Other->value);
    }

    /**
     * The API has dropped free_no_credit and free_hold_expired, so UsageCounts
     * no longer carries them. The SDK and the API are deployed separately, so
     * an answer that still sends both has to parse without failing.
     */
    public function testUsageCountsParseWithOrWithoutTheDroppedFields(): void
    {
        $common = [
            'checks' => 12,
            'charged' => 7,
            'free_not_found' => 1,
            'free_duplicate' => 0,
            'free_unavailable' => 0,
            'free_invalid_qr' => 0,
            'free_invalid_file' => 0,
            'free_qr_tampered' => 0,
            'free_too_old' => 0,
            'free_system_error' => 0,
        ];

        // An older deployment still sends the two dropped counts: they are
        // ignored rather than causing a failure.
        $before = UsageCounts::fromArray($common + ['free_no_credit' => 3, 'free_hold_expired' => 2]);
        self::assertSame(12, $before->checks);
        self::assertSame(0, $before->freeOther, 'a server without the field counts nothing there');

        $after = UsageCounts::fromArray($common + ['free_other' => 5]);
        self::assertSame(5, $after->freeOther);

        self::assertSame('OTHER', FreeReason::Other->value);
        self::assertSame(FreeReason::Other, FreeReason::tryFrom('OTHER'));
    }

    /**
     * An endpoint the Checkslip team turned off reads back as the STAFF case,
     * and a reason this release has no case for still reaches the caller as
     * the raw string, which is what EndpointDisabledReason's doc promises.
     */
    public function testEndpointDisabledReasonCarriesStaffAndAnUnknownReason(): void
    {
        $base = [
            'id' => 'ep_1',
            'url' => 'https://shop.test/hooks',
            'description' => null,
            'event_types' => ['slip.checked'],
            'enabled' => false,
            'secret_hint' => '…a1b2',
            'previous_secret_expires_at' => null,
            'created_at' => '2026-11-01T00:00:00Z',
            'updated_at' => '2026-11-01T00:00:00Z',
        ];

        $staff = Endpoint::fromArray(['disabled_reason' => 'STAFF'] + $base);
        self::assertSame(EndpointDisabledReason::Staff, $staff->disabledReason);
        self::assertSame('STAFF', EndpointDisabledReason::Staff->value);

        $later = Endpoint::fromArray(['disabled_reason' => 'SOMETHING_ADDED_LATER'] + $base);
        self::assertSame('SOMETHING_ADDED_LATER', $later->disabledReason);
    }

    /**
     * A ledger entry written when staff restore an account reads back as the
     * AccountRestored case, and a reason this release has no case for still
     * reaches the caller as the raw string. The billing contract calls
     * CreditReason an open set, so a value added later must not throw.
     */
    public function testCreditReasonCarriesAccountRestoredAndAnUnknownReason(): void
    {
        $base = [
            'id' => '0193a1f0-0000-7000-8000-000000000001',
            'delta' => 50,
            'balance_after' => 50,
            'expires_at_after' => null,
            'free_reason' => null,
            'ref_type' => 'STAFF',
            'ref_id' => null,
            'created_at' => '2026-11-12T00:00:00Z',
        ];

        $restored = CreditEntry::fromArray(['reason' => 'ACCOUNT_RESTORED'] + $base);
        self::assertSame(CreditReason::AccountRestored, $restored->reason);
        self::assertSame('ACCOUNT_RESTORED', CreditReason::AccountRestored->value);

        $extended = CreditEntry::fromArray(['reason' => 'EXPIRY_EXTENDED', 'delta' => 0] + $base);
        self::assertSame(CreditReason::ExpiryExtended, $extended->reason);
        self::assertSame(0, $extended->delta);

        // The response may leave lot_id out, and an extension names its lot
        // while delta is 0.
        self::assertNull($extended->lotId);
        $extension = ['reason' => 'EXPIRY_EXTENDED', 'delta' => 0] + $base;
        self::assertNull(CreditEntry::fromArray(['lot_id' => null] + $extension)->lotId);
        self::assertSame('lot-1', CreditEntry::fromArray(['lot_id' => 'lot-1'] + $extension)->lotId);

        $later = CreditEntry::fromArray(['reason' => 'SOMETHING_ADDED_LATER'] + $base);
        self::assertSame('SOMETHING_ADDED_LATER', $later->reason);
    }
}
