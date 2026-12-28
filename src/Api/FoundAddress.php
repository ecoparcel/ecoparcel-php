<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** An address on the map. What the map does not know is empty. */
final class FoundAddress
{
    public function __construct(
        /** The whole address in one line, to show in a list. */
        public readonly string $label,
        /** Latitude. */
        public readonly float $latitude,
        /** Longitude. */
        public readonly float $longitude,
        /** Street and number. */
        public readonly string|null $address,
        /** City. */
        public readonly string|null $city,
        /** Two-letter country code. */
        public readonly string|null $country,
        /** Postcode. */
        public readonly string|null $postcode,
    ) {
    }

    /** @internal */
    public static function fromWire(\stdClass $wire): self
    {
        return new self(
            label: $wire->label ?? null,
            latitude: $wire->latitude ?? null,
            longitude: $wire->longitude ?? null,
            address: $wire->address ?? null,
            city: $wire->city ?? null,
            country: $wire->country ?? null,
            postcode: $wire->postcode ?? null,
        );
    }
}
