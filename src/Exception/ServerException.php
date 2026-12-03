<?php

declare(strict_types=1);

namespace Checkslip\Exception;

/**
 * HTTP 5xx. Something failed on the Checkslip side or at the source.
 */
class ServerException extends CheckslipException {}
