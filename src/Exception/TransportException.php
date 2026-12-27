<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Exception;

/** No usable answer. A write may have reached the API: repeat it only with the same idempotencyKey. */
class TransportException extends EcoparcelException
{
}
