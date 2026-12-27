<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Exception;

/** Base of every failed call. */
class EcoparcelException extends \RuntimeException
{
    /** The key the write was sent with. Pass it again to repeat the write safely. */
    public ?string $idempotencyKey = null;
}
