<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** An address of My Addresses. */
final class SavedAddress
{
    public function __construct(
        /** Street, house and flat. */
        public readonly string $address,
        /** City. */
        public readonly string $city,
        /** Person the courier asks for. */
        public readonly string $contact_name,
        /** Two-letter country code. */
        public readonly string $country,
        /** Email address. */
        public readonly string $email,
        /** Address id. */
        public readonly string $id,
        /** True for the default recipient. */
        public readonly bool $is_default_recipient,
        /** True for the sender of every order that names none. */
        public readonly bool $is_default_sender,
        /** Phone number. */
        public readonly string $phone,
        /** Postcode. */
        public readonly string $postcode,
        /** Company name. */
        public readonly string|null $company,
        /** County or region. */
        public readonly string|null $county,
    ) {
    }

    /** @internal */
    public static function fromWire(\stdClass $wire): self
    {
        return new self(
            address: $wire->address ?? null,
            city: $wire->city ?? null,
            contact_name: $wire->contact_name ?? null,
            country: $wire->country ?? null,
            email: $wire->email ?? null,
            id: $wire->id ?? null,
            is_default_recipient: $wire->is_default_recipient ?? null,
            is_default_sender: $wire->is_default_sender ?? null,
            phone: $wire->phone ?? null,
            postcode: $wire->postcode ?? null,
            company: $wire->company ?? null,
            county: $wire->county ?? null,
        );
    }
}
