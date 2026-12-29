<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** @internal */
final class Facts
{
    public const SDK_VERSION = '1.2.0';
    public const API_VERSION = '2.0.0';
    public const WEBHOOK_EVENTS = [
        'label.ready' => LabelReadyEvent::class,
        'order.booked' => OrderBookedEvent::class,
        'order.cancelled' => OrderCancelledEvent::class,
        'order.delivered' => OrderDeliveredEvent::class,
        'order.paid' => OrderPaidEvent::class,
        'order.refunded' => OrderRefundedEvent::class,
        'surcharge.added' => SurchargeAddedEvent::class,
        'tracking.updated' => TrackingUpdatedEvent::class,
    ];
}
