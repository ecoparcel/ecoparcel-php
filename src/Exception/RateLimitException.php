<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Exception;

/** 429: too many requests. retryAfter says how many seconds to wait. */
final class RateLimitException extends ApiException
{
}
