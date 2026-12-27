# Changelog

All notable changes to this package are listed here. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the package uses
[semantic versioning](https://semver.org).

## [0.18.0](https://github.com/Checkslip/sdk-php/compare/v0.17.0...v0.18.0) (2026-12-26)


### Features

* a credit entry's reason can say EXPIRY_EXTENDED, when our team moves the expiry of credits to a later date ([90ab272](https://github.com/Checkslip/sdk-php/commit/90ab2729bb90cd2b0ca46b5a6e89f1f85bc1f6bc))

## [0.17.0](https://github.com/Checkslip/sdk-php/compare/v0.16.3...v0.17.0) (2026-12-26)


### Features

* PackageList::$buyerAddressRequired says whether individuals, not only companies, must give an address in the receipt details before a purchase ([bb3753c](https://github.com/Checkslip/sdk-php/commit/bb3753c8f66e43c582917b42b7a5a1164950dc1f))


### Bug Fixes

* the quick start prints accountMasked and handles names and numbers that are null ([9800863](https://github.com/Checkslip/sdk-php/commit/9800863652ada177dc407e04d3ecb16c37293326))


### Miscellaneous Chores

* remove a wording job that checked nothing ([b894814](https://github.com/Checkslip/sdk-php/commit/b894814e6d40955a3e74907f72e3f46c6799e78a))

## [0.16.3](https://github.com/Checkslip/sdk-php/compare/v0.16.2...v0.16.3) (2026-12-21)


### Miscellaneous Chores

* release 0.16.3 to carry the Thai anchor line ([7d89ed2](https://github.com/Checkslip/sdk-php/commit/7d89ed2304c47f167989ae01275306ea836a8702))

## [0.16.2](https://github.com/Checkslip/sdk-php/compare/v0.16.1...v0.16.2) (2026-12-19)


### Bug Fixes

* export fields stay null for a FAILED file ([2a9bdbb](https://github.com/Checkslip/sdk-php/commit/2a9bdbbfc6d021ca613753de48cf79a12cc5ffed))
* ExportState names the lookup history export ([9c75a13](https://github.com/Checkslip/sdk-php/commit/9c75a13e268c416e5fb7a145b54c5cacd844500a))

## [0.16.1](https://github.com/Checkslip/sdk-php/compare/v0.16.0...v0.16.1) (2026-12-19)


### Bug Fixes

* **audit:** give the export states one wording in each language ([435c42f](https://github.com/Checkslip/sdk-php/commit/435c42f1e251e2a78f63349c647e68b24de78ca7))
* **audit:** the document's words for every evidence export field ([d171dc3](https://github.com/Checkslip/sdk-php/commit/d171dc3098154de6598e2056c291e76551da0c81))

## [0.16.0](https://github.com/Checkslip/sdk-php/compare/v0.15.0...v0.16.0) (2026-12-19)


### Features

* **audit:** send the step-up proof with an evidence export ([b8e1a09](https://github.com/Checkslip/sdk-php/commit/b8e1a097fbf6578ad7c007f60780e95afbfe0826))
* **slips:** say where a truncated export stops ([ce1c7c0](https://github.com/Checkslip/sdk-php/commit/ce1c7c035969b137c139ad5a34b2d544f0753e75))


### Bug Fixes

* **audit:** say which thing gets confirmed ([03f5a6e](https://github.com/Checkslip/sdk-php/commit/03f5a6ecf5452c5e169e2ee7b1eb6b5ae5e4a63b))
* **audit:** the export range is 31 days counting both ends ([bd069fc](https://github.com/Checkslip/sdk-php/commit/bd069fc83a48e6a934e5bbd8942b947bbf0f9fa9))


### Miscellaneous Chores

* **ci:** compare the models the document writes in place ([455c41b](https://github.com/Checkslip/sdk-php/commit/455c41b695d5f8771088ebbfa42883184b1f9819))
* **ci:** read the JSON keys go writes by hand ([5dba622](https://github.com/Checkslip/sdk-php/commit/5dba622db6ed3450c05d784fb98e53744e7bf59d))
* **ci:** take the field waiver from the document ([0dfd67e](https://github.com/Checkslip/sdk-php/commit/0dfd67e91b7e92a10fd6abbeee2764475b4b3363))

## [0.15.0](https://github.com/Checkslip/sdk-php/compare/v0.14.1...v0.15.0) (2026-12-19)


### ⚠ BREAKING CHANGES

* **billing:** Order.discount->percent is now ?int, not int. Code that reads it must handle null, which is what a fixed-amount discount code sends.

### Bug Fixes

* **billing:** a fixed-amount discount code sends no percent ([a009791](https://github.com/Checkslip/sdk-php/commit/a009791c89899fb441d1efc69cd1298b62454ad9))


### Miscellaneous Chores

* open the Thai README with SDK rather than library ([3dcf8de](https://github.com/Checkslip/sdk-php/commit/3dcf8de8d403db3758d696eef54809984731eb01))
* say SDK where the Thai README names the delivered package ([01ba26a](https://github.com/Checkslip/sdk-php/commit/01ba26a76aeefcdbd0cf05be3c20fb07addfb944))

## [0.14.1](https://github.com/Checkslip/sdk-php/compare/v0.14.0...v0.14.1) (2026-12-19)


### Bug Fixes

* say that a credit refusal is not kept for the idempotency key ([2157798](https://github.com/Checkslip/sdk-php/commit/215779825ac33f3cc29ae2b32c35ba5f3184d3b0))

## [0.14.0](https://github.com/Checkslip/sdk-php/compare/v0.13.0...v0.14.0) (2026-12-19)


### Features

* read recommended_code on the package list ([d783400](https://github.com/Checkslip/sdk-php/commit/d7834005c3fc517b128b49a806a7e424f7baf2ff))


### Bug Fixes

* name the enum case Outcome::Found in the SlipCheck example ([95077b3](https://github.com/Checkslip/sdk-php/commit/95077b3be0d9e193e895f232dbc9a3a9d6e58be6))

## [0.13.0](https://github.com/Checkslip/sdk-php/compare/v0.12.0...v0.13.0) (2026-12-03)


### Features

* read the supported wallets from the banks list ([966778d](https://github.com/Checkslip/sdk-php/commit/966778d592bc32dde1d46b478d5b73e9f2a0245f))


### Bug Fixes

* say the name is null per script, not per slip ([01263d5](https://github.com/Checkslip/sdk-php/commit/01263d57e924ad005564757d2e9305fa484f4df2))
* say what account and accountMasked each return ([130d67b](https://github.com/Checkslip/sdk-php/commit/130d67b08ad3b5c01cbec313d6ec3b382c35f6a2))


### Documentation

* when `$kind` is `WALLET`, `$accountMasked` is the wallet's phone number with digits hidden, for example 087-xxx-7711, not an account number, so do not label it to your users as one

## [0.12.0](https://github.com/Checkslip/sdk-php/compare/v0.11.1...v0.12.0) (2026-12-03)


### Features

* read the English description of a webhook event type ([48c136a](https://github.com/Checkslip/sdk-php/commit/48c136aae297e473244a4222c5198c913ba318a7))

## [0.11.1](https://github.com/Checkslip/sdk-php/compare/v0.11.0...v0.11.1) (2026-12-03)


### Bug Fixes

* give the lookup one Thai name, and both reasons for a 503 ([6bc09c4](https://github.com/Checkslip/sdk-php/commit/6bc09c4d771051da66055172e73e08033ddc35d1))
* name both reasons a lookup can answer 503 ([f0869d5](https://github.com/Checkslip/sdk-php/commit/f0869d51cf1d59465a4e1faed7821b5dc291baa1))
* use the API's own Thai word for a lookup in the Thai docs ([8a1ef4f](https://github.com/Checkslip/sdk-php/commit/8a1ef4f78eecc9f6059a676cda89bf8e6157d928))
* say an unknown outcome is not a payment, and name the source ([fd7c43b](https://github.com/Checkslip/sdk-php/commit/fd7c43b95745346ec5da595bb57ef6fd9aedd09e))
* say the source in the docs, and finish the 503 reason list ([a891612](https://github.com/Checkslip/sdk-php/commit/a891612b3df44b62b005e990098ad86b79e1c35b))
* say the source in the masked-account line ([88687aa](https://github.com/Checkslip/sdk-php/commit/88687aac471aa913ae52bf449d628f36409ed01d))
* say the source in the package description, and list wallet ([906718c](https://github.com/Checkslip/sdk-php/commit/906718c99c25989e2b781f4a1915c81f5aee9122))
* say the source in the Thai rows the English pass missed ([b63f33c](https://github.com/Checkslip/sdk-php/commit/b63f33cb17013f6890bf21e05fdfca9f7277d884))
* say the source wherever a wallet can answer, in both languages ([01b2796](https://github.com/Checkslip/sdk-php/commit/01b279622d51837b0c8691e761a8bcfeba4d7ba5))
* say the source, not the bank, where a wallet can answer ([3cdfd31](https://github.com/Checkslip/sdk-php/commit/3cdfd3144a45a6e460d5f048ab76b573e9eb373e))
* scope the NOT_SEEN wording to a bank slip ([4c35fe5](https://github.com/Checkslip/sdk-php/commit/4c35fe5b8afd5f48ab10b649c71cfa5dd4604073))
* send each README to the docs in its own language ([18e75ef](https://github.com/Checkslip/sdk-php/commit/18e75ef278a51f250be4a9b98e84b04bc2490d1d))

## [0.11.0](https://github.com/Checkslip/sdk-php/compare/v0.10.1...v0.11.0) (2026-12-02)


### Features

* carry every field the document promises ([cbfcc96](https://github.com/Checkslip/sdk-php/commit/cbfcc96))

    `SlipCheck::$code` and `SlipCheckRecord::$code`, the lookup's code for
    people; `DuplicateOf::$code`, which is null once that first lookup is past
    your history; `Balance::$lastEntryId`; `EvidenceExport::$createdBy`, with a
    new `ExportCreator`; and `Order::$discount`, with a new `Discount` carrying
    the document's own warning: do not take it off `$amount` again, `$amount`
    is what the order asks for.

    New fields go at the end of each constructor, the way this package has
    grown them before, so positional construction does not renumber. A field
    the document requires therefore has a default in the signature;
    `fromArray()` still demands the key, and each docblock says so.


### Bug Fixes

* say what account and account_masked hold on a wallet slip ([198ba1e](https://github.com/Checkslip/sdk-php/commit/198ba1e))

    Both described only the bank case. When `$kind` is `WALLET` they carry the
    wallet's phone number, masked as `xxx-xxx-xxxx` rather than
    `xxx-x-xxxxx-x`, so code written from the old text splits on the dash
    expecting four groups and gets three. `Receiver`'s copies were wrong
    rather than incomplete: they said the fields are null "when $kind is not
    BANK_ACCOUNT", where the document says null when `$kind` is neither
    `BANK_ACCOUNT` nor `WALLET`. For a wallet they hold digits.


### Documentation

* say when a nullable field spelled as a value is actually a bug ([bd133b7](https://github.com/Checkslip/sdk-php/commit/bd133b7))
* put the wallet case in its own paragraph ([91ad1ab](https://github.com/Checkslip/sdk-php/commit/91ad1ab))
* say what to do when a branch merges behind a release tag ([8930061](https://github.com/Checkslip/sdk-php/commit/8930061a375582d7b71b8f9e541cac4640186297))

## [0.10.1](https://github.com/Checkslip/sdk-php/compare/v0.10.0...v0.10.1) (2026-12-02)


### Bug Fixes

* say what account holds on a wallet slip ([f92ef31](https://github.com/Checkslip/sdk-php/commit/f92ef31931de9c966cdceb5e96a89be7e2125f57))

## [0.10.0](https://github.com/Checkslip/sdk-php/compare/v0.9.1...v0.10.0) (2026-12-02)


### ⚠ BREAKING CHANGES

* Party::$bank and SlipSummary::$senderBank are now nullable. A transfer from a wallet has no bank, so the API sends null and these properties are null, so code that reads the bank without a null check fails at runtime. Check $kind first — it can be null — and read $wallet when $kind is WALLET.

### Features

* accept wallet slips ([a786cd3](https://github.com/Checkslip/sdk-php/commit/a786cd3ecfac97a1c3d9436733707526c156db39))

## [0.9.1](https://github.com/Checkslip/sdk-php/compare/v0.9.0...v0.9.1) (2026-12-01)


### Miscellaneous Chores

* release 0.9.1 for the NOT_FOUND wording ([af33fbd](https://github.com/Checkslip/sdk-php/commit/af33fbde82bddf7bdef1756e141f8cda139a7c74))

## [0.9.0](https://github.com/Checkslip/sdk-php/compare/v0.8.1...v0.9.0) (2026-11-20)


### Features

* carry the credit lots and the other fields the API already sends ([de0f51b](https://github.com/Checkslip/sdk-php/commit/de0f51be8d2eb37fedf49a63b9e3db54846fb32a))

## [0.8.1](https://github.com/Checkslip/sdk-php/compare/v0.8.0...v0.8.1) (2026-11-20)


### Bug Fixes

* read a balance that carries no threshold_basis ([e2f71e6](https://github.com/Checkslip/sdk-php/commit/e2f71e61a104f932f05b9c22cd3e395401b9883f))
* `Balance::$thresholdBasis` is now `?string`. The API stopped sending the field to customers, so it is always `null`; code that passes it somewhere expecting a string needs a null check. Reading a balance at all was throwing `UnexpectedResponseException` before this.

## [0.8.0](https://github.com/Checkslip/sdk-php/compare/v0.7.2...v0.8.0) (2026-11-20)


### Features

* read the reason a lookup has no definite answer ([51bf601](https://github.com/Checkslip/sdk-php/commit/51bf60110f55b9db023da59a4cf6cc4dd03f9d3d))

## [0.7.2](https://github.com/Checkslip/sdk-php/compare/v0.7.1...v0.7.2) (2026-11-18)


### Documentation

Wording only; no code or behaviour changed in this release.

* The error example in 0.7.1 and earlier read the error code from `$e->code`.
  That line is a fatal `Error` when it runs: PHP's own `Exception::$code` is a
  protected int, so reading it from outside throws "Cannot access protected
  property" inside your own catch block. **If you copied that example, change
  it to `$e->errorCode`, or call `getErrorCode()`.**
* The README now also states what `$code` and `getCode()` are — PHP's, not
  Checkslip's — and that `getCode()` always returns `0`, so a `0` there is not
  an empty error code.

## [0.7.1](https://github.com/Checkslip/sdk-php/compare/v0.7.0...v0.7.1) (2026-11-17)


### Documentation

Wording only; no code or behaviour changed in this release.

* Every sentence that says where a lookup is answered now says "the banking
  system", because that is how a transfer is read: through the banking
  system's sources, not over a direct line to the bank that sent the money.
  That bank is still named, but only as the holder of the record. Corrected in
  README, the PHPDoc blocks and the Packagist description.
* The sender and receiver names and the last 4 account digits were promised
  without conditions. Those fields can be `null`, and a receiver that is not a
  bank account has no bank or account at all, so the docs now say "as far as
  the bank shows them". Code that compares a name should allow for a missing
  one.

## [0.7.0](https://github.com/Checkslip/sdk-php/compare/v0.6.2...v0.7.0) (2026-11-14)


### Features

* $vat, $priceTotal and the two other VAT fields ([8fdb551](https://github.com/Checkslip/sdk-php/commit/8fdb551d7060fab955f8688902be3680554d310c))


### Bug Fixes

* **docs:** the Outcome enum says why it has nine cases ([6a1df0e](https://github.com/Checkslip/sdk-php/commit/6a1df0e3bf961a5700a972aacccb83ca19f8a43e))
* **docs:** the outcome list and the webhook field match the API ([3d4bf0d](https://github.com/Checkslip/sdk-php/commit/3d4bf0d843980433d2275b0d8b15c8dfa327c25b))

## [0.6.2](https://github.com/Checkslip/sdk-php/compare/v0.6.1...v0.6.2) (2026-11-14)


### Bug Fixes

* $retryAfter and isPending() on a lookup are deprecated ([0e5dd0b](https://github.com/Checkslip/sdk-php/commit/0e5dd0b5f3ad2679c352bb6dcadaa0c2951b14d2))
* **docs:** PENDING is not returned; you get a 503 UNAVAILABLE error ([976a74f](https://github.com/Checkslip/sdk-php/commit/976a74f37cb1ec003cf3055626d57f5c97753227))

## [0.6.1](https://github.com/Checkslip/sdk-php/compare/v0.6.0...v0.6.1) (2026-11-12)


### Bug Fixes

* **docs:** apiKey is required; this client does not read the environment ([69997c9](https://github.com/Checkslip/sdk-php/commit/69997c9d37ed49bf9f29dfcd77d5b6184db2248c))
* **docs:** cast the API key the quick start reads from the environment ([b087676](https://github.com/Checkslip/sdk-php/commit/b087676b640f5101522cc28215153c0d4f993b51))

## [0.6.0](https://github.com/Checkslip/sdk-php/compare/v0.5.0...v0.6.0) (2026-11-12)


### ⚠ BREAKING CHANGES

* the reason on a restored account's credit entry used to read back as the string 'ACCOUNT_RESTORED', because the enum had no case for it. It now reads back as CreditReason::AccountRestored, so code that compared the field with the string stops matching it.

### Features

* a credit entry's reason can say ACCOUNT_RESTORED ([9d427f2](https://github.com/Checkslip/sdk-php/commit/9d427f271185930fd2a225c916d2e4fc2c5ad5b2))

## [0.5.0](https://github.com/Checkslip/sdk-php/compare/v0.4.0...v0.5.0) (2026-11-11)


### ⚠ BREAKING CHANGES

* a STAFF endpoint used to read back as the string 'STAFF', because the enum had no case for it. It now reads back as EndpointDisabledReason::Staff, so code that compared the field with the string stops matching it.

### Features

* disabled_reason can say STAFF ([24bd11c](https://github.com/Checkslip/sdk-php/commit/24bd11c4d49ca0b45968170bc1c6a2b258cee160))


## [0.4.0](https://github.com/Checkslip/sdk-php/compare/v0.3.1...v0.4.0) (2026-11-10)


### ⚠ BREAKING CHANGES

* The $freeReason filter on Slips::list(), Slips::listAll() and SlipExports::create() takes CustomerFreeReason, the nine reasons a customer can receive, instead of FreeReason. PENDING, NO_CREDIT and HOLD_EXPIRED are not among them, so phpstan and psalm flag it; at runtime the value is still sent, and the API accepts only the nine. The reason a lookup reports back is unchanged: still FreeReason|string. Counts still take the filter and still ignore it, so nothing changes there.
* UsageCounts no longer has $freeNoCredit or $freeHoldExpired (free_no_credit and free_hold_expired in the API response). Both had been returning 0 on every account before this release, and the API has now removed them from UsageCounts. Code that reads either one gets a warning and null instead of a number, and nothing stops the program, so delete those reads before you upgrade. phpstan reports it as an undefined property. A lookup that was not charged, with no reason given, counts in $freeOther.

### Features

* the free_reason filter takes the reasons a customer receives ([f41f5f9](https://github.com/Checkslip/sdk-php/commit/f41f5f9405a011d93ebd53ac544784ebb3b90e27))
* UsageCounts no longer has $freeNoCredit or $freeHoldExpired ([f772ea1](https://github.com/Checkslip/sdk-php/commit/f772ea1db69ad501f0e831c6114c931c3edd4feb))


### Bug Fixes

* **docs:** the quick start narrows to Slip before reading the transfer ([7561eaf](https://github.com/Checkslip/sdk-php/commit/7561eafe7a48dfeb9a026318f5c05dd6705e8221))

## [0.3.1](https://github.com/Checkslip/sdk-php/compare/v0.3.0...v0.3.1) (2026-11-10)


### Bug Fixes

* **docs:** say what an exhaustive match really needs ([9a22875](https://github.com/Checkslip/sdk-php/commit/9a22875812e7de76c62caf68ddce80c9b7ae3b89))

## [0.3.0](https://github.com/Checkslip/sdk-php/compare/v0.2.0...v0.3.0) (2026-11-09)


### Features

* **audit:** take several values per request filter ([76d50ac](https://github.com/Checkslip/sdk-php/commit/76d50acc4ad9e88624ff786eb0402bbed7835959))

## [0.2.0](https://github.com/Checkslip/sdk-php/compare/v0.1.1...v0.2.0) (2026-11-09)


### ⚠ BREAKING CHANGES

* **usage:** free_no_credit and free_hold_expired are deprecated and will disappear. The API no longer counts either reason, so both are always 0 and both fields will be removed from the response. They are optional from this version, so code that reads them has to handle them being absent. The counts they used to carry are in free_other.

### Features

* **usage:** add free_other and retire two free counts ([f169ade](https://github.com/Checkslip/sdk-php/commit/f169ade04684b75c477ff36fef59252eabefb9c4))

## [0.1.1](https://github.com/Checkslip/sdk-php/compare/v0.1.0...v0.1.1) (2026-11-09)


### Bug Fixes

* **ci:** bump the version constant and stop CI cancelling itself ([99455d0](https://github.com/Checkslip/sdk-php/commit/99455d0d0914a220c66dd014d1feb37e2ffb30c2))
* **ci:** call publish from the release job ([748fc56](https://github.com/Checkslip/sdk-php/commit/748fc5608bba74bdcece995e9953dfb42d680a2f))
* **ci:** check the release pull request before it is merged ([412510e](https://github.com/Checkslip/sdk-php/commit/412510ea05ce21941bb7c46857ac8de595f0b8b5))
* **ci:** give the artifact step the tag it uses ([2402240](https://github.com/Checkslip/sdk-php/commit/24022400f060e43f2a4d339ce4ef7b9f9355dc81))
* **ci:** publish through the release workflow, never directly ([b6077e3](https://github.com/Checkslip/sdk-php/commit/b6077e3bab64c629aec8d7a69cd08aacabf00abc))
* **ci:** stop the publish job waiting for itself ([5128665](https://github.com/Checkslip/sdk-php/commit/5128665b855dcfc34b744b6333c6224cd21fad80))

## 0.1.0 (2026-11-09)


### ⚠ BREAKING CHANGES

* **api:** nest resources to match the shared surface

### Features

* add the Checkslip API client with typed models ([68257df](https://github.com/Checkslip/sdk-php/commit/68257df44ce01e951510e950bf645dfc4756d9ea))


### Miscellaneous Chores

* cut the first release as 0.1.0 ([5fade17](https://github.com/Checkslip/sdk-php/commit/5fade172f7674101eec36fa4e2abca1b3240aeba))
* set up the composer package and its tooling ([d03cb58](https://github.com/Checkslip/sdk-php/commit/d03cb587d97a250693075af59e6b7f42f53ab241))


### Code Refactoring

* **api:** nest resources to match the shared surface ([19be258](https://github.com/Checkslip/sdk-php/commit/19be2583e42f89dda78ead061bcda5c7f5f0e014))

## [Unreleased]

## [0.1.0] - 2026-11-09

First release.

### Added

- `Checkslip\Client`, built on any PSR-18 HTTP client and PSR-17 factories, found by `php-http/discovery` when you do not pass them.
- Slip lookups with `$client->slips->lookup()`, from QR text or from an `Upload` of the slip image, plus lookup history (`get`, `list`, `listAll`, `counts`) and CSV exports under `$client->slips->exports`.
- Billing: `balance`, `info`, `packages`, `ledger`, `orders` and `receipts`, each with the same `list`/`listAll`/`get` shape as the other Checkslip SDKs.
- Usage, supported banks, and the audit log (activity, request records, evidence files).
- Webhook endpoints and deliveries, and `Checkslip\Webhook\Webhook` for Standard Webhooks signatures, including the two-secret window after a rotation.
- Retries with jitter on 429, 408, 5xx and connection failures, honouring `Retry-After`, and an `Idempotency-Key` on every call that needs one.
- Typed exceptions for every documented error, each carrying the full RFC 9457 problem body.

[Unreleased]: https://github.com/Checkslip/sdk-php/compare/v0.1.0...HEAD
[0.1.0]: https://github.com/Checkslip/sdk-php/releases/tag/v0.1.0
