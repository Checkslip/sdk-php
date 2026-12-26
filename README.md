# checkslip/sdk

[ภาษาไทย](./README.th.md)

SDK ภาษา PHP สำหรับ[เช็คสลิปโอนเงินผ่าน API](https://checkslip.com) ของ Checkslip ส่งข้อความ QR หรือรูปสลิปไปถามธนาคารหรือวอลเล็ทต้นทาง แล้วได้ผลว่าพบรายการโอนนั้นไหม ณ เวลาที่ถาม

The official PHP client for Checkslip's [slip lookup API](https://checkslip.com).

Checkslip looks up Thai transfer slips. You send the text of the QR code on a slip, or a photo of the slip, and Checkslip returns what the source holds for that transfer: amount, time, sender and receiver, as far as it shows them. Whether to accept the payment is your decision, made against your own order.

The package needs PHP 8.2 or later and any [PSR-18](https://www.php-fig.org/psr/psr-18/) HTTP client.

## Install

```sh
composer require checkslip/sdk
```

If your project has no PSR-18 client yet, add one. Guzzle is the common choice:

```sh
composer require checkslip/sdk guzzlehttp/guzzle
```

The client finds an installed client and factories through `php-http/discovery`, so there is nothing to wire up.

## Quick start

Create an API key in the Checkslip web app and keep it on your server.

```php
use Checkslip\Client;
use Checkslip\Model\Slip;

$checkslip = new Client(apiKey: (string) getenv('CHECKSLIP_API_KEY'));
```

### Look up a slip by its QR text

Read the QR code on the slip with any QR reader and send the text.

```php
$check = $checkslip->slips->lookup(
    slip: '00330006000001010306902126302105340875102TH9104F86F',
    clientReference: 'ORDER-10023', // optional, your own id
);

if ($check->isFound() && $check->slip instanceof Slip) {
    $sender = $check->slip->sender;
    $receiver = $check->slip->receiver;
    echo $check->slip->amount->toBaht(), " THB\n";
    // names and numbers can be null when the source does not show them
    echo 'from ', $sender->nameEn ?? '(no English name)', "\n";
    echo 'to ', $receiver->nameEn ?? '(no English name)', "\n";
    echo 'receiver number ', $receiver->accountMasked ?? '(not shown)', "\n";
}
```

Amounts come back in satang (100 satang = 1 baht); `toBaht()` formats them. `account` is the last 4 digits, given only when the source shows all 4, so it is often null. For a wallet, it is the last 4 digits of the phone number. `accountMasked` is the same number with digits hidden in their real places, like `12x-x-xx345-6`, so it is not the last 4. To compare with an account number you know, use `accountMasked`.

### Look up a slip from an image

Pass an `Upload` instead of the QR text. JPEG, PNG and WebP up to 10 MB are accepted. Checkslip reads the QR code from the image and does not store the image.

```php
use Checkslip\Upload;

$check = $checkslip->slips->lookup(slip: Upload::fromPath('/tmp/slip.jpg'));
```

From an uploaded file in a request:

```php
$check = $checkslip->slips->lookup(
    slip: Upload::fromString($contents, filename: 'slip.jpg', contentType: 'image/jpeg'),
);
```

Pass the QR text or an image, not both.

### Outcomes

`$check->outcome` is one of:

| Outcome     | Meaning                                                                                       | Credit used |
| ----------- | --------------------------------------------------------------------------------------------- | ----------- |
| `FOUND`     | The source returned the transfer. Details are in `$check->slip`.                                | 1           |
| `NOT_FOUND` | No transfer matching this slip at the time of the lookup.                                      | 0           |
| `DUPLICATE` | This account already looked this transfer up and found it, within the time we keep transfer references · `$check->duplicateOf` points to the check that found it | 0           |
| `PENDING`   | Not in use yet. A lookup is answered in one call, so when the source does not show the transfer, or does not give a usable answer, the API answers with a 503 `UNAVAILABLE` error and does not look again. The value stays in the type, so existing code still compiles. `$check->retryAfter` is deprecated and is always `null`. | 0 |

These are normal results, so the SDK returns them. Problems with the request itself, such as an unreadable QR code, come back as exceptions.

## Errors

Every exception extends `Checkslip\Exception\CheckslipException`, which carries the HTTP `$status`, the problem code in `$errorCode` (or the `getErrorCode()` method), the `$requestId` to quote to support, and the full [RFC 9457](https://www.rfc-editor.org/rfc/rfc9457) problem body.

`$code` and `getCode()` belong to PHP's `Exception`, not to Checkslip: reading `$e->code` from outside throws an `Error` because it is protected, and `getCode()` always returns `0`.

```php
use Checkslip\Exception\InsufficientCreditException;
use Checkslip\Exception\RateLimitException;
use Checkslip\Exception\UnprocessableEntityException;
use Checkslip\Exception\CheckslipException;

try {
    $check = $checkslip->slips->lookup(slip: $qr);
} catch (UnprocessableEntityException $e) {
    // The text is not a slip QR code, the QR was altered, or the slip is too old.
    // $e->errorCode is INVALID_QR, QR_TAMPERED, TOO_OLD or INVALID_FILE. No credit used.
} catch (InsufficientCreditException $e) {
    // Top up credits.
} catch (RateLimitException $e) {
    echo "retry in {$e->retryAfter} s\n";
} catch (CheckslipException $e) {
    error_log("{$e->status} {$e->errorCode} {$e->requestId} {$e->getMessage()}");
    throw $e;
}
```

| Exception                         | When                                                              |
| --------------------------------- | ----------------------------------------------------------------- |
| `BadRequestException`             | 400                                                               |
| `AuthenticationException`         | 401, the API key is missing, wrong or revoked                     |
| `InsufficientCreditException`     | 402, `NO_CREDIT` or `CREDIT_EXPIRED`                              |
| `PermissionDeniedException`       | 403, the key lacks the scope this call needs                      |
| `NotFoundException`               | 404                                                               |
| `ConflictException`               | 409                                                               |
| `GoneException`                   | 410, the resource is gone for good, such as an expired export     |
| `UnprocessableEntityException`    | 422, and 413 or 415 for a bad upload                              |
| `RateLimitException`              | 429, with `$retryAfter` in seconds                                |
| `ServerException`                 | 5xx other than 503                                                |
| `ServiceUnavailableException`     | 503, with `$reason` and `$retryAfter` when the API sends them      |
| `ConnectionException`             | no response arrived                                               |
| `UnexpectedResponseException`     | the response was not the shape the API documents                  |
| `WebhookVerificationException`    | a webhook signature or timestamp did not check out                |

### No definite answer (503 `UNAVAILABLE`)

A lookup the source does not settle throws `ServiceUnavailableException` with `$errorCode` `UNAVAILABLE`, and uses no credit. `$reason` (or `getReason()`) says why, and `$retryAfter` is the wait the API asked for.

| `$reason`       | What it means                                                                                                       | `$retryAfter` |
| --------------- | ------------------------------------------------------------------------------------------------------------------- | ------------- |
| `"NOT_SEEN"`    | For a bank slip, the bank does not show this transfer at the time of the lookup. One made moments ago may not be there yet. | 60 s          |
| `"SOURCE_DOWN"` | No usable answer from the source.                                                                           | 30 s          |

```php
use Checkslip\Exception\ServiceUnavailableException;

try {
    $check = $checkslip->slips->lookup(slip: $qr);
} catch (ServiceUnavailableException $e) {
    if ($e->reason === 'NOT_SEEN') {
        // Nothing to show yet. Ask again later with the same idempotency key.
    }
    echo 'ask again in ' . ($e->retryAfter ?? 30) . " s\n";
    throw $e;
}
```

Handle a `null` or unknown reason the way you handle `"SOURCE_DOWN"`. An `UNAVAILABLE` that comes from a failure of ours carries no reason at all, and the API can add reasons this release of the SDK does not list.

Every lookup sends an `Idempotency-Key`, so the client has already waited out `Retry-After` and asked again (twice by default) before the exception reaches you: a `NOT_SEEN` lookup can take about two minutes to come back. Set `maxRetries: 0` to do that waiting yourself.

## Retries

The client retries on its own, up to `maxRetries` times (default 2), waiting 0.5 s, then 1 s, then 2 s and so on with random jitter. It only retries when repeating the request cannot do anything twice: 429 and 408, 5xx and connection failures on GET, PUT and DELETE, and anything carrying an `Idempotency-Key`. When the response has `Retry-After`, the client waits that long.

Turn it off with `new Client(apiKey: $key, maxRetries: 0)`.

## Idempotency

`slips->lookup()` always sends an `Idempotency-Key`. A repeat with the same key returns the first result and never uses a second credit. A credit refusal (402) is not kept, so once the account has credit again, retry with the same key. If you do not pass one, the SDK generates a key and reuses it for that call's retries only.

If your process can crash and run the same job again, pass a key built from your own data so the second run is not charged for the lookup again:

```php
$checkslip->slips->lookup(slip: $qr, idempotencyKey: "order-{$order->id}-slip-1");
```

## Pagination

Every list has a pair of methods. `listAll()` walks every page and yields each item, following the cursor for you:

```php
foreach ($checkslip->slips->listAll(outcome: [Outcome::Found]) as $record) {
    echo $record->requestId, "\n";
}
```

`list()` gives you one page at a time:

```php
$page = $checkslip->slips->list(transRef: '630210534087');
foreach ($page as $record) {
    echo $record->requestId, "\n";
}
while ($page = $page->nextPage()) {
    // ...
}
```

To resume later, store `$page->nextCursor` and pass it back as `cursor`.

## Webhooks

Checkslip sends a `slip.checked` message to your endpoints when a lookup finishes. Messages are signed with the [Standard Webhooks](https://www.standardwebhooks.com) scheme. Check the signature before you trust a message:

```php
use Checkslip\Webhook\Webhook;
use Checkslip\Exception\WebhookVerificationException;

$webhook = new Webhook(getenv('CHECKSLIP_WEBHOOK_SECRET'));

try {
    $event = $webhook->verify($rawRequestBody, $request->getHeaders());
    if ($event->type === EventType::SlipChecked) {
        $data = $event->slipChecked();
        // $data->requestId, $data->outcome, $data->clientReference
    }
    http_response_code(204);
} catch (WebhookVerificationException $e) {
    http_response_code(400);
}
```

With a PSR-7 server request, `verifyRequest($request)` reads the body and headers for you.

Pass the raw body, before any JSON decoding. Checkslip retries a message that does not get a 2xx answer, and every retry has the same `webhook-id`, so store the ids you have handled and skip repeats.

After you rotate a secret, the old one works for 24 hours and each message carries two signatures. Pass both during the switch: `new Webhook([$newSecret, $oldSecret])`.

## What the client covers

| Resource | Methods |
| --- | --- |
| `$client->slips` | `lookup`, `get`, `list`, `listAll`, `counts`, and `exports` (not available yet: `create`, `get`, `downloadPart`) |
| `$client->banks` | `list` |
| `$client->billing` | `balance->get`, `info` (`get`, `update`), `packages->list`, `ledger` (`list`, `listAll`), `orders` (`list`, `listAll`, `get`, `sync`), `receipts` (`list`, `listAll`, `get`) |
| `$client->usage` | `get` |
| `$client->audit` | `events` (`list`, `listAll`, `get`), `requests` (`list`, `listAll`, `get`), `exports` (`list`, `listAll`, `create`, `get`, `download`) |
| `$client->webhooks` | `verify`, `eventTypes->list`, `endpoints` (`list`, `listAll`, `create`, `get`, `update`, `delete`, `recover`, `rotateSecret`, `sendTest`), `deliveries` (`list`, `listAll`, `get`, `redeliver`) |

The same names, in the same shape, are in the JavaScript, Go and Rust clients.

Downloads return a PSR-7 `StreamInterface`, so a large CSV or evidence file does not have to fit in memory.

## Configuration

```php
$checkslip = new Client(
    apiKey: 'csk_...',                      // required: this client does not read the environment
    baseUrl: 'https://api.checkslip.com',   // default
    maxRetries: 2,                          // default
    timeout: 30.0,                          // seconds per attempt, applied to Guzzle and Symfony clients
    httpClient: $myPsr18Client,             // default: discovered
);
```

## Links

- Documentation: https://checkslip.com/en/docs
- API reference: https://checkslip.com/en/docs/reference
- Other SDKs: [JavaScript](https://github.com/Checkslip/sdk-js), [Go](https://github.com/Checkslip/sdk-go), [Rust](https://github.com/Checkslip/sdk-rust)
