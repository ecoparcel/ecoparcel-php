<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** Every webhook of the account. */
final class WebhookList
{
    public function __construct(
        /**
         * Newest first.
         * @var list<Webhook>
         */
        public readonly array $items,
    ) {
    }

    /** @internal */
    public static function fromWire(\stdClass $wire): self
    {
        return new self(
            items: isset($wire->items) ? array_map(Webhook::fromWire(...), $wire->items) : null,
        );
    }
}
