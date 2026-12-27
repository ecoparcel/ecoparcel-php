<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** Events a webhook endpoint can receive. */
final class WebhookEventType
{
    public const ORDER_PAID = 'order.paid';
    public const ORDER_BOOKED = 'order.booked';
    public const LABEL_READY = 'label.ready';
    public const TRACKING_UPDATED = 'tracking.updated';
    public const ORDER_DELIVERED = 'order.delivered';
    public const ORDER_CANCELLED = 'order.cancelled';
    public const ORDER_REFUNDED = 'order.refunded';
    public const SURCHARGE_ADDED = 'surcharge.added';
}
