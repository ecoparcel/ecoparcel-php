<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** Kind of tax identifier. */
final class TaxIdType
{
    public const EORI = 'eori';
    public const VAT = 'vat';
    public const IOSS = 'ioss';
    public const VOEC = 'voec';
    public const PERSONAL_ID = 'personal_id';
}
