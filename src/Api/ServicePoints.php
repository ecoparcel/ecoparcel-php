<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** The points this order can use, nearest first. A side where the courier comes to the door is empty, and so is one without an address. */
final class ServicePoints
{
    public function __construct(
        /**
         * Where the recipient can collect it.
         * @var list<ServicePoint>
         */
        public readonly array $consignee_points,
        /**
         * Where the sender can drop the parcel off.
         * @var list<ServicePoint>
         */
        public readonly array $shipper_points,
    ) {
    }

    /** @internal */
    public static function fromWire(\stdClass $wire): self
    {
        return new self(
            consignee_points: isset($wire->consignee_points) ? array_map(ServicePoint::fromWire(...), $wire->consignee_points) : null,
            shipper_points: isset($wire->shipper_points) ? array_map(ServicePoint::fromWire(...), $wire->shipper_points) : null,
        );
    }
}
