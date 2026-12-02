<?php

declare(strict_types=1);

/**
 * Exercise this SDK against the real API.
 *
 * An SDK whose tests pass against recorded responses can still fail the first
 * time it meets prod: a header the API rejects, a field the document describes
 * but the deploy does not send, an error shape the typed exception does not
 * match. The unit suite cannot see any of that, by design — it must not need
 * the network.
 *
 * The key is read from a file and never printed. Run it with
 *
 *   CHECKSLIP_SMOKE_KEY_FILE=/path/to/key php examples/smoke.php
 *
 * A lookup only costs a credit when it finds a transfer, so the image step
 * runs only when CHECKSLIP_SMOKE_IMAGE names one. The rest are reads.
 */

require __DIR__ . '/../vendor/autoload.php';

use Checkslip\Client;
use Checkslip\Enum\EventType;
use Checkslip\Enum\PartyKind;
use Checkslip\Exception\CheckslipException;
use Checkslip\Exception\NotFoundException;
use Checkslip\Upload;

$failed = 0;

function step(string $name, callable $fn): void
{
    global $failed;
    try {
        printf("PASS  %s: %s\n", $name, $fn());
    } catch (\Throwable $e) {
        ++$failed;
        printf("FAIL  %s: %s: %s\n", $name, $e::class, $e->getMessage());
    }
}

$path = getenv('CHECKSLIP_SMOKE_KEY_FILE');
if ($path === false || $path === '') {
    fwrite(STDERR, "set CHECKSLIP_SMOKE_KEY_FILE to the file holding the key\n");
    exit(2);
}
$key = @file_get_contents($path);
if ($key === false) {
    fwrite(STDERR, "cannot read the key file\n");
    exit(2);
}
// Only the trimmed contents, straight into the client. The constructor marks
// the parameter #[\SensitiveParameter], so it stays out of stack traces too.
$client = new Client(trim($key));

step('banks', function () use ($client): string {
    $banks = $client->banks->list();
    if ($banks === []) {
        throw new \RuntimeException('the list is empty');
    }
    // php gives `code` as a string here, where go gives a typed BankCode.
    // Not a defect: the document calls the field an open set, and each
    // language is free in how it spells that. Worth knowing when reading a
    // snippet from one tab beside another.
    return sprintf('%d banks, first %s', count($banks), $banks[0]->code);
});

// A QR payload the API cannot read. It is refused before any bank is asked, so
// it costs nothing, and it is the cheapest way to see whether the typed
// exception survives a real response.
step('invalid qr is a typed error', function () use ($client): string {
    try {
        $client->slips->lookup('not-a-qr-payload');
    } catch (CheckslipException $e) {
        if ($e->errorCode !== 'INVALID_QR') {
            throw new \RuntimeException("wanted INVALID_QR, got {$e->errorCode}");
        }
        return sprintf('code %s, status %d', $e->errorCode, $e->status ?? 0);
    }
    throw new \RuntimeException('the lookup did not raise');
});

step('history page (slip:read)', function () use ($client): string {
    $page = $client->slips->list(limit: 2);
    $note = sprintf('%d rows', count($page->items));
    if ($page->items !== []) {
        $note .= sprintf(', first request %s', $page->items[0]->requestId);
    }
    return $note;
});

step('credit balance (billing:read)', function () use ($client): string {
    return sprintf('%d credits left', $client->billing->balance->get()->credits);
});

step('audit events (audit:read)', function () use ($client): string {
    return sprintf('%d rows', count($client->audit->events->list(limit: 1)->items));
});

step('webhook endpoints (webhook:read)', function () use ($client): string {
    return sprintf('%d endpoints', count($client->webhooks->endpoints->list(limit: 5)->items));
});

step('event types (webhook:read)', function () use ($client): string {
    return sprintf('%d event types', count($client->webhooks->eventTypes->list()));
});

// The only step that writes. Everything it creates is deleted in the same
// step, including when a check in the middle fails: an endpoint left behind on
// a real account would keep receiving deliveries.
//
// It needs a key that may write webhooks. With a read-only key the API refuses
// the create and the step says so instead of failing, so one file works with
// either key.
step('webhook endpoint lifecycle (webhook:write)', function () use ($client): string {
    $url = sprintf('https://example.com/checkslip-sdk-smoke/%s', bin2hex(random_bytes(8)));
    try {
        // create() already defaults event types to the one the API accepts
        // here. EventType also holds WebhookTest, which the API refuses in
        // this field with UNKNOWN_EVENT_TYPE: it is a type the API sends, not
        // one you can subscribe to.
        $created = $client->webhooks->endpoints->create(
            url: $url,
            eventTypes: [EventType::SlipChecked],
            description: 'checkslip SDK smoke test, deleted in the same run',
        );
    } catch (CheckslipException $e) {
        if ($e->errorCode === 'FORBIDDEN') {
            return 'skipped: this key cannot write webhooks';
        }
        if ($e->errorCode === 'ENDPOINT_LIMIT_REACHED') {
            return 'skipped: the account is at its endpoint limit, so nothing was created';
        }
        throw $e;
    }

    $done = [];
    $deleted = false;
    try {
        if ($created->endpoint->url !== $url) {
            throw new RuntimeException(sprintf('url came back as %s', $created->endpoint->url));
        }
        // Whether the secret arrived is worth checking. The value itself is
        // never printed.
        if ($created->secret === '') {
            throw new RuntimeException('create returned no secret');
        }
        $done[] = 'created ' . $created->endpoint->id;

        $fetched = $client->webhooks->endpoints->get($created->endpoint->id);
        if ($fetched->url !== $url) {
            throw new RuntimeException(sprintf('get returned %s', $fetched->url));
        }
        if (!$fetched->enabled) {
            throw new RuntimeException('a new endpoint should be enabled');
        }
        $hintBefore = $fetched->secretHint;

        $note = 'checkslip SDK smoke test, updated then deleted';
        $updated = $client->webhooks->endpoints->update($created->endpoint->id, description: $note);
        if ($updated->description !== $note) {
            throw new RuntimeException('update did not return the new description');
        }
        $done[] = 'updated';

        $rotation = $client->webhooks->endpoints->rotateSecret($created->endpoint->id);
        if ($rotation->previousSecretExpiresAt === null) {
            throw new RuntimeException('rotation did not say when the old secret stops signing');
        }
        $afterRotation = $client->webhooks->endpoints->get($created->endpoint->id);
        if ($afterRotation->secretHint === $hintBefore) {
            throw new RuntimeException('the secret hint did not change, so the secret may not have');
        }
        $done[] = 'secret rotated';

        $delivery = $client->webhooks->endpoints->sendTest($created->endpoint->id);
        $done[] = 'test delivery ' . $delivery->id;

        // Deleted here, not only in the finally, so that the delete is itself
        // checked and the endpoint is gone before the next step runs.
        $client->webhooks->endpoints->delete($created->endpoint->id);
        $deleted = true;
        $done[] = 'deleted';

        try {
            $client->webhooks->endpoints->get($created->endpoint->id);
            throw new RuntimeException('the endpoint is still readable after delete');
        } catch (NotFoundException) {
            $done[] = 'gone';
        }
    } finally {
        // The safety net for a check that failed before the delete above. It
        // reports rather than throws: it must not replace the failure that led
        // here, and it has to be said out loud because it leaves something
        // behind on a real account.
        if (!$deleted) {
            try {
                $client->webhooks->endpoints->delete($created->endpoint->id);
            } catch (CheckslipException $e) {
                if ($e->errorCode !== 'ENDPOINT_NOT_FOUND') {
                    printf("      LEFT BEHIND: delete %s failed: %s\n", $created->endpoint->id, $e->getMessage());
                }
            }
        }
    }

    return implode(', ', $done);
});

$image = getenv('CHECKSLIP_SMOKE_IMAGE');
if ($image !== false && $image !== '') {
    step('wallet slip image', function () use ($client, $image): string {
        $check = $client->slips->lookup(Upload::fromPath($image));
        $note = sprintf('outcome %s, request %s', $check->outcome->value, $check->requestId);
        $kind = $check->slip?->kind;
        if ($kind instanceof PartyKind) {
            $note .= sprintf(', kind %s', $kind->value);
        }
        return $note;
    });
} else {
    echo "SKIP  wallet slip image: set CHECKSLIP_SMOKE_IMAGE to run it\n";
}

echo "\n";
if ($failed > 0) {
    printf("php: %d step(s) failed\n", $failed);
    exit(1);
}
echo "php: ALL PASS\n";
