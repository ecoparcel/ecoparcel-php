<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** Where a shipment is. Holds no names or street addresses. */
final class Tracking
{
    public function __construct(
        /** Country it is sent to. */
        public readonly string $destination_country,
        /** Order id. */
        public readonly string $order_id,
        /** Country it is sent from. */
        public readonly string $origin_country,
        /**
         * Every parcel.
         * @var list<ParcelTracking>
         */
        public readonly array $parcels,
        /**
         * Where the order stands.
         * @var OrderStatus::*
         */
        public readonly string $status,
        /** Planned pickup day. */
        public readonly string|null $collection_date,
        /** Expected delivery day. */
        public readonly string|null $estimated_delivery_date,
    ) {
    }

    /** @internal */
    public static function fromWire(\stdClass $wire): self
    {
        return new self(
            destination_country: $wire->destination_country ?? null,
            order_id: $wire->order_id ?? null,
            origin_country: $wire->origin_country ?? null,
            parcels: isset($wire->parcels) ? array_map(ParcelTracking::fromWire(...), $wire->parcels) : null,
            status: $wire->status ?? null,
            collection_date: $wire->collection_date ?? null,
            estimated_delivery_date: $wire->estimated_delivery_date ?? null,
        );
    }
}
