# checkslip/sdk

[English](./README.md)

SDK ของ PHP อย่างเป็นทางการสำหรับ [API ตรวจสลิป](https://checkslip.com) ของ Checkslip

Checkslip ดึงข้อมูลรายการโอนเงินจากสลิปโอนเงินของไทย คุณส่งข้อความใน QR code บนสลิป หรือรูปสลิปมา แล้ว Checkslip คืนข้อมูลที่ต้นทางมีสำหรับรายการนั้น ได้แก่ จำนวนเงิน เวลา ผู้โอนและผู้รับ ส่วนการตัดสินใจว่าจะรับเงินนั้นหรือไม่เป็นของคุณ โดยเทียบกับออร์เดอร์ของคุณเอง

SDK นี้ต้องใช้ PHP 8.2 ขึ้นไป และไคลเอนต์ HTTP ที่เป็น [PSR-18](https://www.php-fig.org/psr/psr-18/) ตัวใดก็ได้

## ติดตั้ง

```sh
composer require checkslip/sdk
```

ถ้าโปรเจกต์ยังไม่มีไคลเอนต์ PSR-18 ให้ติดตั้งเพิ่ม ที่นิยมคือ Guzzle

```sh
composer require checkslip/sdk guzzlehttp/guzzle
```

ไคลเอนต์จะหาตัวที่ติดตั้งไว้เองผ่าน `php-http/discovery` จึงไม่ต้องตั้งค่าอะไรเพิ่ม

## เริ่มใช้งาน

ออก API key ในเว็บแอปของ Checkslip แล้วเก็บไว้ที่ฝั่งเซิร์ฟเวอร์

```php
use Checkslip\Client;
use Checkslip\Model\Slip;

$checkslip = new Client(apiKey: (string) getenv('CHECKSLIP_API_KEY'));
```

### ดึงข้อมูลจากข้อความ QR บนสลิป

อ่าน QR code บนสลิปด้วยตัวอ่าน QR อะไรก็ได้ แล้วส่งข้อความที่ได้มา

```php
$check = $checkslip->slips->lookup(
    slip: '00330006000001010306902126302105340875102TH9104F86F',
    clientReference: 'ORDER-10023', // ไม่บังคับ เป็น id ของคุณเอง
);

if ($check->isFound() && $check->slip instanceof Slip) {
    $sender = $check->slip->sender;
    $receiver = $check->slip->receiver;
    echo $check->slip->amount->toBaht(), " บาท\n";
    // ชื่อและเลขเป็น null ได้ เมื่อต้นทางไม่แสดง
    echo 'จาก ', $sender->nameTh ?? '(ไม่มีชื่อภาษาไทย)', "\n";
    echo 'ถึง ', $receiver->nameTh ?? '(ไม่มีชื่อภาษาไทย)', "\n";
    echo 'เลขผู้รับ ', $receiver->accountMasked ?? '(ไม่แสดง)', "\n";
}
```

จำนวนเงินคืนมาเป็นสตางค์ (100 สตางค์ = 1 บาท) ใช้ `toBaht()` จัดรูปแบบได้ `account` คือ 4 หลักท้าย ถ้าต้นทางแสดงไม่ครบทั้ง 4 หลัก ช่องนี้จะเป็น null ซึ่งเกิดขึ้นบ่อย ถ้าเป็นวอลเล็ทคือ 4 หลักท้ายของเบอร์โทร ส่วน `accountMasked` คือเลขเดียวกันแบบปิดหลักอื่นไว้ หลักที่เห็นอยู่ในตำแหน่งจริงของเลข เช่น 12x-x-xx345-6 จึงไม่ใช่ 4 หลักท้าย ถ้าจะเทียบกับเลขบัญชีที่คุณรู้ ให้ใช้ `accountMasked`

### ดึงข้อมูลจากรูปสลิป

ส่ง `Upload` แทนข้อความ QR รับไฟล์ JPEG, PNG และ WebP ขนาดไม่เกิน 10 MB Checkslip จะอ่าน QR จากรูปให้ และไม่เก็บรูปไว้

```php
use Checkslip\Upload;

$check = $checkslip->slips->lookup(slip: Upload::fromPath('/tmp/slip.jpg'));
```

ถ้าเป็นไฟล์ที่ผู้ใช้อัปโหลดมาใน request

```php
$check = $checkslip->slips->lookup(
    slip: Upload::fromString($contents, filename: 'slip.jpg', contentType: 'image/jpeg'),
);
```

ส่งข้อความ QR หรือรูป อย่างใดอย่างหนึ่ง ไม่ใช่ทั้งคู่

### ผลลัพธ์

`$check->outcome` เป็นค่าใดค่าหนึ่งต่อไปนี้

| ผลลัพธ์      | ความหมาย                                                                                   | ใช้เครดิต |
| ----------- | ------------------------------------------------------------------------------------------ | --------- |
| `FOUND`     | ต้นทางคืนรายการโอนมา ข้อมูลอยู่ใน `$check->slip`                                              | 1         |
| `NOT_FOUND` | ไม่มีรายการที่ตรงกับสลิปนี้ ณ เวลาที่ถาม                                                         | 0         |
| `DUPLICATE` | บัญชีนี้เคยดึงข้อมูลแล้วพบรายการนี้ ภายในช่วงที่เราเก็บเลขอ้างอิงรายการไว้ · `$check->duplicateOf` ชี้ไปที่การตรวจครั้งที่พบ | 0         |
| `PENDING`   | ยังไม่เปิดใช้ · การตรวจสอบรายการโอนกับต้นทางจบในครั้งเดียว ถ้าต้นทางไม่แสดงรายการ ณ เวลาที่ถาม หรือไม่ให้คำตอบที่ใช้ได้ API จะตอบ error 503 `UNAVAILABLE` และไม่ตรวจซ้ำ · ค่านี้ยังอยู่ใน type โค้ดเดิมจึงยัง compile ได้ · `$check->retryAfter` ถูกทำเครื่องหมาย deprecated และเป็น `null` เสมอ | 0 |

ทั้งหมดนี้เป็นผลลัพธ์ปกติ SDK จึงคืนค่ากลับมา ส่วนปัญหาที่ตัวคำขอเอง เช่น QR ที่อ่านไม่ออก จะโยนเป็น exception

## ข้อผิดพลาด

ทุก exception สืบทอดจาก `Checkslip\Exception\CheckslipException` ซึ่งเก็บ `$status` ของ HTTP, รหัสข้อผิดพลาดใน `$errorCode` (หรือเมธอด `getErrorCode()`), `$requestId` ที่ใช้แจ้งทีมซัพพอร์ต และเนื้อหา problem ตาม [RFC 9457](https://www.rfc-editor.org/rfc/rfc9457) ทั้งก้อน

`$code` และ `getCode()` เป็นของ `Exception` ใน PHP ไม่ใช่รหัสข้อผิดพลาดของ Checkslip · `$e->code` อ่านจากข้างนอกไม่ได้ จะได้ `Error` เพราะเป็น protected และ `getCode()` คืน `0` เสมอ

```php
use Checkslip\Exception\InsufficientCreditException;
use Checkslip\Exception\RateLimitException;
use Checkslip\Exception\UnprocessableEntityException;
use Checkslip\Exception\CheckslipException;

try {
    $check = $checkslip->slips->lookup(slip: $qr);
} catch (UnprocessableEntityException $e) {
    // ข้อความไม่ใช่ QR ของสลิป หรือ QR ถูกแก้ หรือสลิปเก่าเกินไป
    // $e->errorCode เป็น INVALID_QR, QR_TAMPERED, TOO_OLD หรือ INVALID_FILE และไม่หักเครดิต
} catch (InsufficientCreditException $e) {
    // เครดิตไม่พอ ต้องเติม
} catch (RateLimitException $e) {
    echo "ลองใหม่ในอีก {$e->retryAfter} วินาที\n";
} catch (CheckslipException $e) {
    error_log("{$e->status} {$e->errorCode} {$e->requestId} {$e->getMessage()}");
    throw $e;
}
```

| Exception                      | เกิดเมื่อ                                               |
| ------------------------------ | ------------------------------------------------------ |
| `BadRequestException`          | 400                                                    |
| `AuthenticationException`      | 401 API key หาย ผิด หรือถูกยกเลิก                        |
| `InsufficientCreditException`  | 402 `NO_CREDIT` หรือ `CREDIT_EXPIRED`                   |
| `PermissionDeniedException`    | 403 key ไม่มีสิทธิ์ที่คำขอนี้ต้องใช้                        |
| `NotFoundException`            | 404                                                    |
| `ConflictException`            | 409                                                    |
| `GoneException`                | 410 ของหายไปแล้วถาวร เช่น export ที่หมดอายุ                |
| `UnprocessableEntityException` | 422 รวมถึง 413 และ 415 เมื่ออัปโหลดไฟล์ไม่ถูกต้อง          |
| `RateLimitException`           | 429 มี `$retryAfter` เป็นวินาที                          |
| `ServerException`              | 5xx ที่ไม่ใช่ 503                                        |
| `ServiceUnavailableException`  | 503 มี `$reason` และ `$retryAfter` เมื่อ API ส่งมา          |
| `ConnectionException`          | ไม่ได้รับคำตอบเลย                                        |
| `UnexpectedResponseException`  | คำตอบไม่ตรงรูปแบบที่ API ประกาศไว้                        |
| `WebhookVerificationException` | ลายเซ็นหรือเวลาของ webhook ไม่ผ่าน                        |

### ยังไม่ได้ผลว่าพบรายการหรือไม่ (503 `UNAVAILABLE`)

ถ้าต้นทางไม่แสดงรายการ ณ เวลาที่ถาม หรือไม่ให้คำตอบที่ใช้ได้ การค้นครั้งนั้นจะโยน `ServiceUnavailableException` ที่ `$errorCode` เป็น `UNAVAILABLE` และไม่หักเครดิต ช่อง `$reason` (หรือเมธอด `getReason()`) บอกเหตุ และ `$retryAfter` คือเวลาที่ API ขอให้รอ

| `$reason`       | หมายความว่า                                                        | `$retryAfter` |
| --------------- | ------------------------------------------------------------------ | ------------- |
| `"NOT_SEEN"`    | สำหรับสลิปธนาคาร ธนาคารไม่แสดงรายการนี้ ณ เวลาที่ถาม รายการที่เพิ่งโอนอาจยังไม่ขึ้น | 60 วินาที      |
| `"SOURCE_DOWN"` | ยังไม่ได้คำตอบที่ใช้ได้จากต้นทาง                                  | 30 วินาที      |

```php
use Checkslip\Exception\ServiceUnavailableException;

try {
    $check = $checkslip->slips->lookup(slip: $qr);
} catch (ServiceUnavailableException $e) {
    if ($e->reason === 'NOT_SEEN') {
        // ยังไม่มีรายการให้เห็น ถามใหม่ภายหลังด้วย idempotency key เดิม
    }
    echo 'ถามใหม่ในอีก ' . ($e->retryAfter ?? 30) . " วินาที\n";
    throw $e;
}
```

ถ้า `$reason` เป็น `null` หรือเจอค่าที่ไม่รู้จัก ให้ทำแบบเดียวกับ `"SOURCE_DOWN"` · `UNAVAILABLE` ที่เกิดจากความผิดพลาดของเราเองจะไม่มีเหตุติดมาด้วย และ API เพิ่มเหตุใหม่ที่ SDK รุ่นนี้ยังไม่รู้จักได้

ทุกการค้นส่ง `Idempotency-Key` ก่อนที่ exception จะมาถึงคุณ client จึงรอตาม `Retry-After` และถามซ้ำให้แล้ว (ค่าเริ่มต้น 2 ครั้ง) การค้นที่ได้ `NOT_SEEN` จึงใช้เวลากลับมาได้ราวสองนาที ถ้าอยากรอเองให้ตั้ง `maxRetries: 0`

## การลองใหม่

ไคลเอนต์ลองใหม่ให้เองไม่เกิน `maxRetries` ครั้ง (ค่าเริ่มต้น 2) โดยรอ 0.5 วินาที แล้ว 1 วินาที แล้ว 2 วินาที เพิ่มขึ้นเรื่อย ๆ พร้อมสุ่มเวลาเล็กน้อย และลองใหม่เฉพาะกรณีที่ส่งซ้ำแล้วไม่เกิดผลสองครั้ง ได้แก่ 429 กับ 408, 5xx และการเชื่อมต่อล้มเหลวบน GET, PUT, DELETE และคำขอที่มี `Idempotency-Key` ถ้าคำตอบมี `Retry-After` มาด้วยก็จะรอตามนั้น

ปิดได้ด้วย `new Client(apiKey: $key, maxRetries: 0)`

## Idempotency

`slips->lookup()` ส่ง `Idempotency-Key` ทุกครั้ง การส่งซ้ำด้วย key เดิมจะได้ผลลัพธ์แรกกลับมาและไม่หักเครดิตรอบสอง คำตอบที่ปฏิเสธเพราะเครดิต (402) ไม่ถูกเก็บไว้ เมื่อบัญชีมีเครดิตใช้ได้อีกครั้ง ส่งซ้ำด้วย key เดิมได้เลย ถ้าคุณไม่ได้ส่ง key มา SDK จะสร้างให้และใช้ซ้ำเฉพาะตอนที่มันลองใหม่เองในคำขอนั้น

ถ้าโปรเซสของคุณอาจพังแล้วรันงานเดิมซ้ำ ให้ส่ง key ที่สร้างจากข้อมูลของคุณเอง เพื่อให้รอบสองไม่ถูกหักเครดิตซ้ำ

```php
$checkslip->slips->lookup(slip: $qr, idempotencyKey: "order-{$order->id}-slip-1");
```

## การแบ่งหน้า

รายการทุกชุดมีเมธอดคู่กัน `listAll()` ไล่ทุกหน้าและคืนทีละรายการ โดยตาม cursor ให้เอง

```php
foreach ($checkslip->slips->listAll(outcome: [Outcome::Found]) as $record) {
    echo $record->requestId, "\n";
}
```

ถ้าต้องการทีละหน้า ให้ใช้ `list()`

```php
$page = $checkslip->slips->list(transRef: '630210534087');
foreach ($page as $record) {
    echo $record->requestId, "\n";
}
while ($page = $page->nextPage()) {
    // ...
}
```

ถ้าจะทำต่อภายหลัง ให้เก็บ `$page->nextCursor` ไว้ แล้วส่งกลับมาเป็น `cursor`

## Webhooks

Checkslip ส่งข้อความ `slip.checked` ไปที่ endpoint ของคุณเมื่อการดึงข้อมูลสลิปเสร็จ ข้อความถูกเซ็นด้วยมาตรฐาน [Standard Webhooks](https://www.standardwebhooks.com) ให้ตรวจลายเซ็นก่อนเชื่อข้อความทุกครั้ง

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

ถ้าใช้ PSR-7 server request เรียก `verifyRequest($request)` ได้เลย มันอ่าน body และ header ให้

ต้องส่ง body ดิบ ก่อนแปลง JSON · Checkslip จะส่งข้อความซ้ำถ้าไม่ได้รับคำตอบ 2xx และทุกครั้งที่ส่งซ้ำจะมี `webhook-id` เดิม จึงควรเก็บ id ที่จัดการแล้วไว้ และข้ามของซ้ำ

หลังเปลี่ยน secret ตัวเก่าใช้ได้อีก 24 ชั่วโมง และข้อความจะมีลายเซ็นสองชุด ช่วงนั้นให้ส่งทั้งสองตัว `new Webhook([$newSecret, $oldSecret])`

## ฟังก์ชันที่มี

| Resource | เมธอด |
| --- | --- |
| `$client->slips` | `lookup`, `get`, `list`, `listAll`, `counts` และ `exports` (ยังไม่เปิด: `create`, `get`, `downloadPart`) |
| `$client->banks` | `list` |
| `$client->billing` | `balance->get`, `info` (`get`, `update`), `packages->list`, `ledger` (`list`, `listAll`), `orders` (`list`, `listAll`, `get`, `sync`), `receipts` (`list`, `listAll`, `get`) |
| `$client->usage` | `get` |
| `$client->audit` | `events` (`list`, `listAll`, `get`), `requests` (`list`, `listAll`, `get`), `exports` (`list`, `listAll`, `create`, `get`, `download`) |
| `$client->webhooks` | `verify`, `eventTypes->list`, `endpoints` (`list`, `listAll`, `create`, `get`, `update`, `delete`, `recover`, `rotateSecret`, `sendTest`), `deliveries` (`list`, `listAll`, `get`, `redeliver`) |

ชื่อชุดเดียวกันและโครงเดียวกันนี้อยู่ในไคลเอนต์ JavaScript, Go และ Rust ด้วย

การดาวน์โหลดคืนค่าเป็น `StreamInterface` ของ PSR-7 ทำให้ไฟล์ CSV หรือไฟล์หลักฐานขนาดใหญ่ไม่ต้องโหลดเข้าหน่วยความจำทั้งก้อน

## การตั้งค่า

```php
$checkslip = new Client(
    apiKey: 'csk_...',                      // ต้องส่งเอง: ไคลเอนต์ตัวนี้ไม่อ่าน environment ให้
    baseUrl: 'https://api.checkslip.com',   // ค่าเริ่มต้น
    maxRetries: 2,                          // ค่าเริ่มต้น
    timeout: 30.0,                          // วินาทีต่อหนึ่งครั้ง ใช้กับไคลเอนต์ Guzzle และ Symfony
    httpClient: $myPsr18Client,             // ค่าเริ่มต้น: หาไคลเอนต์ PSR-18 ที่ติดตั้งไว้ให้เอง
);
```

## ลิงก์

- เอกสาร: https://checkslip.com/docs
- API reference: https://checkslip.com/docs/reference
- SDK ภาษาอื่น: [JavaScript](https://github.com/Checkslip/sdk-js), [Go](https://github.com/Checkslip/sdk-go), [Rust](https://github.com/Checkslip/sdk-rust)
