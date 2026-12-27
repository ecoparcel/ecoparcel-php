<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** An extra and its price for this shipment. */
final class QuotedAddOn
{
    public function __construct(
        /**
         * Send this in `add_ons` of the order.
         * @var AddOn::*
         */
        public readonly string $code,
        /** Name to show. */
        public readonly string $name,
        /** Price for the whole shipment. */
        public readonly Price $price,
    ) {
    }

    /** @internal */
    public static function fromWire(\stdClass $wire): self
    {
        return new self(
            code: $wire->code ?? null,
            name: $wire->name ?? null,
            price: isset($wire->price) ? Price::fromWire($wire->price) : null,
        );
    }
}
