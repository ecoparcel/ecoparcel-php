<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** An address events are sent to. */
final class Webhook
{
    public function __construct(
        /** When it was made. */
        public readonly string $created_at,
        /**
         * Events it receives.
         * @var list<WebhookEventType::*>
         */
        public readonly array $events,
        /** False once it failed for days in a row and was switched off. Delete it and create it again. */
        public readonly bool $is_active,
        /** Address events are sent to. */
        public readonly string $url,
    ) {
    }

    /** @internal */
    public static function fromWire(\stdClass $wire): self
    {
        return new self(
            created_at: $wire->created_at ?? null,
            events: $wire->events ?? null,
            is_active: $wire->is_active ?? null,
            url: $wire->url ?? null,
        );
    }
}
