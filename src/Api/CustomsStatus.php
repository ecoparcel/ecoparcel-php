<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** Where an order stands on its customs declaration. */
final class CustomsStatus
{
    public const NOT_REQUIRED = 'not_required';
    public const MISSING = 'missing';
    public const COMPLETE = 'complete';
}
