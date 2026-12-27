<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** The version of a service: the cheapest, the fast one, or the one that needs no printer. */
final class ServiceVariant
{
    public const ECONOMY = 'economy';
    public const EXPRESS = 'express';
    public const NO_PRINTER = 'no_printer';
}
