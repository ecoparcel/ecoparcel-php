<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Exception;

/** 409: the price is no longer expected_total. Nothing was charged; details holds the new price. */
final class PriceChangedException extends ConflictException
{
}
