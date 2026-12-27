<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** One end of an order. */
final class Address
{
    public function __construct(
        /** Person the courier asks for. */
        public readonly string $contact_name,
        /** Two-letter country code. */
        public readonly string $country,
        /** Email address. */
        public readonly string $email,
        /** Phone number. */
        public readonly string $phone,
        /** Street, house and flat. */
        public readonly string|null $address,
        /** City. */
        public readonly string|null $city,
        /** Company name. */
        public readonly string|null $company,
        /** County or region. */
        public readonly string|null $county,
        /** Postcode. */
        public readonly string|null $postcode,
    ) {
    }

    /** @internal */
    public static function fromWire(\stdClass $wire): self
    {
        return new self(
            contact_name: $wire->contact_name ?? null,
            country: $wire->country ?? null,
            email: $wire->email ?? null,
            phone: $wire->phone ?? null,
            address: $wire->address ?? null,
            city: $wire->city ?? null,
            company: $wire->company ?? null,
            county: $wire->county ?? null,
            postcode: $wire->postcode ?? null,
        );
    }
}
