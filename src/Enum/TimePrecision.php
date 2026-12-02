<?php

declare(strict_types=1);

namespace Checkslip\Enum;

/**
 * How precise transferred_at is: SECOND to the second, MINUTE to the minute
 * only. For MINUTE the source gives no seconds, so we write :00; do not
 * compare the seconds, compare to the minute. We may add new words: treat one
 * you do not know as MINUTE.
 */
enum TimePrecision: string
{
    case Second = 'SECOND';
    case Minute = 'MINUTE';
}
