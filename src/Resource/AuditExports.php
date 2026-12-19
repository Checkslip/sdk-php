<?php

declare(strict_types=1);

namespace Checkslip\Resource;

use Checkslip\Enum\Stream;
use Checkslip\Internal\Query;
use Checkslip\Model\EvidenceExport;
use Checkslip\Page;
use Psr\Http\Message\StreamInterface;

/**
 * Evidence files for an auditor, a bank or a court.
 */
final class AuditExports extends AbstractResource
{
    /**
     * @return Page<EvidenceExport>
     */
    public function list(?int $limit = null, ?string $cursor = null): Page
    {
        return $this->page('/api/audit/exports', ['limit' => $limit, 'cursor' => $cursor], EvidenceExport::fromArray(...));
    }

    /**
     * Every evidence file across all pages.
     *
     * @return \Generator<int, EvidenceExport>
     */
    public function listAll(?int $limit = null, ?string $cursor = null): \Generator
    {
        return $this->list($limit, $cursor)->autoPaging();
    }

    /**
     * Requests an evidence file. Comes back QUEUED; poll {@see get()}.
     * The same Idempotency-Key returns the same file instead of building another.
     *
     * Only closed days can be exported: not today, and yesterday only from 10
     * minutes after midnight UTC, so schedule a nightly job after 00:10 UTC.
     *
     * @param \DateTimeInterface|string $fromDay The first UTC day of the range, included. It must be a closed day.
     * @param \DateTimeInterface|string $toDay The last UTC day of the range, included. It must be a closed day and not before $fromDay. A range is at most 31 days, counting both $fromDay and $toDay; for a longer period, request several files.
     * @param list<Stream|string>|null $streams What the file holds. Today the only choice is the account activity (AUDIT_EVENTS); you may leave it out.
     * @param string|null $stepUpProof Send it only when the request comes through the Checkslip assistant: the proof you get after confirming your password (action AUDIT_EXPORT). Other requests do not need it, and it is ignored there. A proof works once and only for AUDIT_EXPORT: sending the same proof again, or a proof made for another action, answers 403 STEP_UP_REQUIRED, and you confirm your password again.
     */
    public function create(
        \DateTimeInterface|string $fromDay,
        \DateTimeInterface|string $toDay,
        ?array $streams = null,
        ?string $idempotencyKey = null,
        ?string $stepUpProof = null,
    ): EvidenceExport {
        $body = ['from_day' => Query::date($fromDay), 'to_day' => Query::date($toDay)];
        if ($streams !== null) {
            $body['streams'] = Query::list($streams) ?? [];
        }
        if ($stepUpProof !== null) {
            $body['step_up_proof'] = $stepUpProof;
        }

        return EvidenceExport::fromArray($this->transport->json('POST', '/api/audit/exports', [], $body, self::idempotency($idempotencyKey))[0]);
    }

    public function get(string $exportId): EvidenceExport
    {
        return EvidenceExport::fromArray($this->fetch(self::path('/api/audit/exports/%s', $exportId)));
    }

    /**
     * Downloads a READY evidence file (newline-delimited JSON) as a stream.
     * Compare its SHA-256 with {@see EvidenceExport::$sha256}.
     */
    public function download(string $exportId): StreamInterface
    {
        return $this->transport->send('GET', self::path('/api/audit/exports/%s/file', $exportId))->getBody();
    }
}
