<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** Why a transportation type is missing from a quote. */
final class UnavailableReason
{
    public const ROUTE_NOT_SERVED = 'route_not_served';
    public const POSTCODE_NOT_SERVED = 'postcode_not_served';
    public const TOO_HEAVY = 'too_heavy';
    public const TOO_LARGE = 'too_large';
    public const TOO_MANY_PARCELS = 'too_many_parcels';
    public const PACKAGE_TYPE_NOT_SERVED = 'package_type_not_served';
    public const BUSINESS_ONLY = 'business_only';
}
