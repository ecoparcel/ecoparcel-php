<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** A price with its VAT shown apart. */
final class Price
{
    public function __construct(
        /** Price without VAT. */
        public readonly string $net,
        /** What is charged: net plus VAT. */
        public readonly string $total,
        /** VAT part of the total. */
        public readonly string $vat,
        /** ISO 4217 currency code. */
        public readonly string $currency,
    ) {
    }

    /** @internal */
    public static function fromWire(\stdClass $wire): self
    {
        return new self(
            net: $wire->net ?? null,
            total: $wire->total ?? null,
            vat: $wire->vat ?? null,
            currency: $wire->currency ?? 'EUR',
        );
    }
}
