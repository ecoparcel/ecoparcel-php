<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** A new webhook with its signing secret, which is shown only this once. */
final class WebhookWithSecret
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
        /** Signs every event by the Standard Webhooks scheme. Keep it on your server. */
        public readonly string $secret,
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
            secret: $wire->secret ?? null,
            url: $wire->url ?? null,
        );
    }
}
