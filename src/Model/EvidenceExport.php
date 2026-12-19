<?php

declare(strict_types=1);

namespace Checkslip\Model;

use Checkslip\Enum\ExportState;
use Checkslip\Enum\Stream;
use Checkslip\Internal\Arr;
use Checkslip\Internal\Enums;

/**
 * An evidence file of the audit log for a range of closed UTC days.
 * Poll it until READY or FAILED. The file is deleted after $expiresAt, while
 * the manifest stays.
 */
final class EvidenceExport
{
    /**
     * @param list<Stream|string> $streams
     */
    public function __construct(
        public readonly string $exportId,
        /**
         * How far the file has got.
         *
         * - QUEUED = waiting its turn.
         * - RUNNING = being built.
         * - READY = ready to download.
         * - FAILED = could not be built; request a new file with a new
         *   Idempotency-Key.
         * - EXPIRED = the file was deleted after $expiresAt; the manifest
         *   still shows, the file can no longer be downloaded.
         */
        public readonly ExportState|string $status,
        /** The first UTC day of the requested range, included. */
        public readonly \DateTimeImmutable $fromDay,
        /** The last UTC day of the requested range, included. */
        public readonly \DateTimeImmutable $toDay,
        /**
         * What the file holds. Today the only choice is the account activity
         * (AUDIT_EVENTS).
         */
        public readonly array $streams,
        /** When the file was requested. */
        public readonly \DateTimeImmutable $createdAt,
        /**
         * When the file was finished. null until it is READY, and stays null
         * for a FAILED file.
         */
        public readonly ?\DateTimeImmutable $readyAt,
        /**
         * The file is deleted after this time, while the manifest stays;
         * download it before then. null until it is READY, and stays null for
         * a FAILED file.
         */
        public readonly ?\DateTimeImmutable $expiresAt,
        /**
         * The SHA-256 of every file byte before the manifest line, to check
         * that a download is whole and unchanged. The same value comes in the
         * Repr-Digest header of the download. null until it is READY, and
         * stays null for a FAILED file.
         */
        public readonly ?string $sha256,
        /**
         * The size in bytes of the file before the manifest line (the same
         * bytes the sha256 covers). null until it is READY, and stays null
         * for a FAILED file.
         */
        public readonly ?int $sizeBytes,
        /**
         * The number of records in the file: the lines before the manifest
         * line. null until it is READY, and stays null for a FAILED file.
         */
        public readonly ?int $recordCount,
        /**
         * The version of the file layout. A new value means the lines of the
         * file changed shape. null until it is READY, and stays null for a
         * FAILED file.
         */
        public readonly ?string $format,
        /** Who asked for the export. */
        public readonly ?ExportCreator $createdBy = null,
    ) {}

    /**
     * @param array<string, mixed> $d
     */
    public static function fromArray(array $d): self
    {
        $manifest = Arr::objOrNull($d, 'manifest') ?? [];

        return new self(
            Arr::str($d, 'export_id'),
            Enums::of(ExportState::class, Arr::str($d, 'status')),
            Arr::date($d, 'from_day'),
            Arr::date($d, 'to_day'),
            Enums::list(Stream::class, Arr::strings($d, 'streams')),
            Arr::date($d, 'created_at'),
            Arr::dateOrNull($d, 'ready_at'),
            Arr::dateOrNull($d, 'expires_at'),
            Arr::strOrNull($manifest, 'sha256'),
            Arr::intOrNull($manifest, 'size_bytes'),
            Arr::intOrNull($manifest, 'record_count'),
            Arr::strOrNull($manifest, 'format'),
            ExportCreator::fromNullable(Arr::objOrNull($d, 'created_by')),
        );
    }

    public function isReady(): bool
    {
        return $this->status === ExportState::Ready;
    }
}
