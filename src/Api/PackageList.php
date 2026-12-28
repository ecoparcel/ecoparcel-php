<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** Every package of the account. */
final class PackageList
{
    public function __construct(
        /**
         * The default one first, then the newest.
         * @var list<Package>
         */
        public readonly array $items,
    ) {
    }

    /** @internal */
    public static function fromWire(\stdClass $wire): self
    {
        return new self(
            items: isset($wire->items) ? array_map(Package::fromWire(...), $wire->items) : null,
        );
    }
}
