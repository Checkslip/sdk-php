<?php

declare(strict_types=1);

namespace Checkslip\Model;

use Checkslip\Enum\ActorType;
use Checkslip\Internal\Arr;
use Checkslip\Internal\Enums;

/**
 * Who asked for an export.
 */
final class ExportCreator
{
    public function __construct(
        /** What kind of actor asked for it. */
        public readonly ActorType|string $type,
        /** The actor's id, or null when there is none to name. */
        public readonly ?string $id = null,
    ) {}

    /**
     * @param array<string, mixed> $d
     */
    public static function fromArray(array $d): self
    {
        return new self(
            Enums::of(ActorType::class, Arr::str($d, 'type')),
            Arr::strOrNull($d, 'id'),
        );
    }

    /**
     * @param array<string, mixed>|null $d
     */
    public static function fromNullable(?array $d): ?self
    {
        return $d === null ? null : self::fromArray($d);
    }
}
