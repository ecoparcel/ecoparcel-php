<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Exception;

/** 400: the request could not be read, or it lacks an Idempotency-Key. */
final class BadRequestException extends ApiException
{
}
