<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** An order as a list shows it. */
final class OrderSummary
{
    public function __construct(
        /** When the order was made. */
        public readonly string $created_at,
        /** Country it is sent to. */
        public readonly string $destination_country,
        /** Order id. */
        public readonly string $id,
        /** True once the order is paid. */
        public readonly bool $is_paid,
        /** Total with extras and fees. */
        public readonly Price $price,
        /**
         * Where the order was made.
         * @var OrderSource::*
         */
        public readonly string $source,
        /**
         * Where the order stands.
         * @var OrderStatus::*
         */
        public readonly string $status,
        /**
         * How the parcel travels.
         * @var TransportationType::*
         */
        public readonly string $transportation_type,
        /** Pickup or drop-off day. */
        public readonly string|null $collection_date,
        /** Who receives. */
        public readonly string|null $consignee_name,
        /** Your own number for the order. */
        public readonly string|null $reference,
    ) {
    }

    /** @internal */
    public static function fromWire(\stdClass $wire): self
    {
        return new self(
            created_at: $wire->created_at ?? null,
            destination_country: $wire->destination_country ?? null,
            id: $wire->id ?? null,
            is_paid: $wire->is_paid ?? null,
            price: isset($wire->price) ? Price::fromWire($wire->price) : null,
            source: $wire->source ?? null,
            status: $wire->status ?? null,
            transportation_type: $wire->transportation_type ?? null,
            collection_date: $wire->collection_date ?? null,
            consignee_name: $wire->consignee_name ?? null,
            reference: $wire->reference ?? null,
        );
    }
}
