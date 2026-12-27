<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** An amount with its currency. */
final class Money
{
    public function __construct(
        /** Decimal string with two decimals. */
        public readonly string $amount,
        /** ISO 4217 currency code. Prices and payments are in EUR. */
        public readonly string $currency,
    ) {
    }

    /** @internal */
    public static function fromWire(\stdClass $wire): self
    {
        return new self(
            amount: $wire->amount ?? null,
            currency: $wire->currency ?? 'EUR',
        );
    }
}
