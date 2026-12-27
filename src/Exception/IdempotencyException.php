<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Exception;

/** 409: the Idempotency-Key was used for another request, or its first request is still running. */
final class IdempotencyException extends ConflictException
{
}
