<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** One service with its full price. */
final class QuotedService
{
    public function __construct(
        /**
         * Extras you can add to the order.
         * @var list<QuotedAddOn>
         */
        public readonly array $add_ons,
        /** Expected delivery when collected on that day. */
        public readonly string $estimated_delivery_date,
        /** First day we can take the parcels. */
        public readonly string $first_collection_date,
        /**
         * Who can pay import taxes. Empty when the route needs no customs.
         * @var list<Incoterm::*>
         */
        public readonly array $incoterms,
        /** Price of all parcels, without extras. */
        public readonly Price $price,
        /** True when the sender must print a label. */
        public readonly bool $printer_required,
        /** Most working days on the way. */
        public readonly int $transit_days_max,
        /** Fewest working days on the way. */
        public readonly int $transit_days_min,
        /**
         * Send this in the order.
         * @var TransportationType::*
         */
        public readonly string $transportation_type,
        /**
         * Send this in the order. `economy` is the cheapest.
         * @var ServiceVariant::*
         */
        public readonly string $variant,
    ) {
    }

    /** @internal */
    public static function fromWire(\stdClass $wire): self
    {
        return new self(
            add_ons: isset($wire->add_ons) ? array_map(QuotedAddOn::fromWire(...), $wire->add_ons) : null,
            estimated_delivery_date: $wire->estimated_delivery_date ?? null,
            first_collection_date: $wire->first_collection_date ?? null,
            incoterms: $wire->incoterms ?? null,
            price: isset($wire->price) ? Price::fromWire($wire->price) : null,
            printer_required: $wire->printer_required ?? null,
            transit_days_max: $wire->transit_days_max ?? null,
            transit_days_min: $wire->transit_days_min ?? null,
            transportation_type: $wire->transportation_type ?? null,
            variant: $wire->variant ?? null,
        );
    }
}
