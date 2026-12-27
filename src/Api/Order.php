<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** The full order. */
final class Order
{
    public function __construct(
        /**
         * Extras bought with the order.
         * @var list<AddOn::*>
         */
        public readonly array $add_ons,
        /** Who receives. */
        public readonly Address $consignee,
        /** When the order was made. */
        public readonly string $created_at,
        /**
         * `missing` means the order needs `customs` before it can be paid.
         * @var CustomsStatus::*
         */
        public readonly string $customs_status,
        /** Order id. */
        public readonly string $id,
        /** True when the label can be downloaded. */
        public readonly bool $is_label_ready,
        /** True once the order is paid. */
        public readonly bool $is_paid,
        /**
         * Parcels or pallets.
         * @var PackageType::*
         */
        public readonly string $package_type,
        /**
         * Every parcel.
         * @var list<OrderParcel>
         */
        public readonly array $parcels,
        /** Total with extras and fees. */
        public readonly Price $price,
        /** Who sends. */
        public readonly Address $shipper,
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
        /**
         * Version of the service. An express order reads as `economy`.
         * @var ServiceVariant::*
         */
        public readonly string $variant,
        /** What cancelling costs now. Empty when the order cannot be cancelled. */
        public readonly CancelTerms|null $cancel,
        /** Pickup or drop-off day. */
        public readonly string|null $collection_date,
        /**
         * Only for an unpaid order: the days the courier can come. Change `collection_date` to one of them.
         * @var list<string>
         */
        public readonly array $collection_dates,
        /** Only when the recipient uses a locker or parcel shop: where to collect it. */
        public readonly OrderPoint|null $consignee_point,
        /** Expected delivery day. */
        public readonly string|null $estimated_delivery_date,
        /** Your own number for the order. */
        public readonly string|null $reference,
        /** Only when the sender uses a locker or parcel shop: where to drop the parcel off. */
        public readonly OrderPoint|null $shipper_point,
        /** Only for a paid order: the tracking page to share with the recipient. */
        public readonly string|null $tracking_url,
        /**
         * Only when there is something to know about the call you just made.
         * @var list<string>
         */
        public readonly array $warnings,
    ) {
    }

    /** @internal */
    public static function fromWire(\stdClass $wire): self
    {
        return new self(
            add_ons: $wire->add_ons ?? null,
            consignee: isset($wire->consignee) ? Address::fromWire($wire->consignee) : null,
            created_at: $wire->created_at ?? null,
            customs_status: $wire->customs_status ?? null,
            id: $wire->id ?? null,
            is_label_ready: $wire->is_label_ready ?? null,
            is_paid: $wire->is_paid ?? null,
            package_type: $wire->package_type ?? null,
            parcels: isset($wire->parcels) ? array_map(OrderParcel::fromWire(...), $wire->parcels) : null,
            price: isset($wire->price) ? Price::fromWire($wire->price) : null,
            shipper: isset($wire->shipper) ? Address::fromWire($wire->shipper) : null,
            status: $wire->status ?? null,
            transportation_type: $wire->transportation_type ?? null,
            variant: $wire->variant ?? null,
            cancel: isset($wire->cancel) ? CancelTerms::fromWire($wire->cancel) : null,
            collection_date: $wire->collection_date ?? null,
            collection_dates: $wire->collection_dates ?? [],
            consignee_point: isset($wire->consignee_point) ? OrderPoint::fromWire($wire->consignee_point) : null,
            estimated_delivery_date: $wire->estimated_delivery_date ?? null,
            reference: $wire->reference ?? null,
            shipper_point: isset($wire->shipper_point) ? OrderPoint::fromWire($wire->shipper_point) : null,
            tracking_url: $wire->tracking_url ?? null,
            warnings: $wire->warnings ?? [],
        );
    }
}
