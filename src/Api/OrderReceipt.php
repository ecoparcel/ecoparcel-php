<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** What you need after creating or paying an order. The rest is in `GET /orders/{order}`. */
final class OrderReceipt
{
    public function __construct(
        /** Order id. */
        public readonly string $id,
        /** True once the order is paid. */
        public readonly bool $is_paid,
        /** Total with extras and fees. */
        public readonly Price $price,
        /**
         * Where the order stands.
         * @var OrderStatus::*
         */
        public readonly string $status,
        /** Pickup or drop-off day. */
        public readonly string|null $collection_date,
        /**
         * Only for an unpaid order: the days the courier can come. Change `collection_date` to one of them.
         * @var list<string>
         */
        public readonly array $collection_dates,
        /** Only when the recipient uses a locker or parcel shop: where to collect it. */
        public readonly OrderPoint|null $consignee_point,
        /** The label file as base64. Only for a paid order whose label was ready in time: later it is in `GET /orders/{order}/label`. */
        public readonly string|null $label,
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
            id: $wire->id ?? null,
            is_paid: $wire->is_paid ?? null,
            price: isset($wire->price) ? Price::fromWire($wire->price) : null,
            status: $wire->status ?? null,
            collection_date: $wire->collection_date ?? null,
            collection_dates: $wire->collection_dates ?? [],
            consignee_point: isset($wire->consignee_point) ? OrderPoint::fromWire($wire->consignee_point) : null,
            label: $wire->label ?? null,
            reference: $wire->reference ?? null,
            shipper_point: isset($wire->shipper_point) ? OrderPoint::fromWire($wire->shipper_point) : null,
            tracking_url: $wire->tracking_url ?? null,
            warnings: $wire->warnings ?? [],
        );
    }
}
