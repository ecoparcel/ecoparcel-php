<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** A locker or parcel shop. */
final class ServicePoint
{
    public function __construct(
        /** Street and number. */
        public readonly string $address,
        /** City. */
        public readonly string $city,
        /** Two-letter country code. */
        public readonly string $country,
        /** Send this as `shipper_point` or `consignee_point`. */
        public readonly string $id,
        /** Latitude. */
        public readonly float $latitude,
        /** Longitude. */
        public readonly float $longitude,
        /** Its name. */
        public readonly string $name,
        /** Postcode. */
        public readonly string $postcode,
        /**
         * Kind of point.
         * @var ServicePointType::*
         */
        public readonly string $type,
        /** Often opening hours or how to find it. */
        public readonly string|null $description,
        /** Kilometres from the address of the order, or from the spot you sent. */
        public readonly float|null $distance_km,
    ) {
    }

    /** @internal */
    public static function fromWire(\stdClass $wire): self
    {
        return new self(
            address: $wire->address ?? null,
            city: $wire->city ?? null,
            country: $wire->country ?? null,
            id: $wire->id ?? null,
            latitude: $wire->latitude ?? null,
            longitude: $wire->longitude ?? null,
            name: $wire->name ?? null,
            postcode: $wire->postcode ?? null,
            type: $wire->type ?? null,
            description: $wire->description ?? null,
            distance_km: $wire->distance_km ?? null,
        );
    }
}
