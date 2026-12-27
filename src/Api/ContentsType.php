<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** Reason for export. */
final class ContentsType
{
    public const SALE_OF_GOODS = 'sale_of_goods';
    public const GIFT = 'gift';
    public const COMMERCIAL_SAMPLE = 'commercial_sample';
    public const RETURNED_GOODS = 'returned_goods';
    public const PERSONAL_EFFECTS = 'personal_effects';
    public const TEMPORARY_EXPORT = 'temporary_export';
    public const NOT_SOLD = 'not_sold';
    public const INTRA_COMPANY_TRANSFER = 'intra_company_transfer';
}
