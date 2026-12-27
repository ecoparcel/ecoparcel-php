<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** The way of one parcel. */
final class ParcelTracking
{
    public function __construct(
        /**
         * Newest first.
         * @var list<TrackingEvent>
         */
        public readonly array $events,
        /** Parcel id. */
        public readonly string $parcel_id,
        /**
         * Where the parcel stands.
         * @var ParcelStatus::*
         */
        public readonly string $status,
    ) {
    }

    /** @internal */
    public static function fromWire(\stdClass $wire): self
    {
        return new self(
            events: isset($wire->events) ? array_map(TrackingEvent::fromWire(...), $wire->events) : null,
            parcel_id: $wire->parcel_id ?? null,
            status: $wire->status ?? null,
        );
    }
}
