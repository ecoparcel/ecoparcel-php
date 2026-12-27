<?php

/**
 * Receive webhooks: check the signature, handle each event once, answer fast.
 * `ECOPARCEL_WEBHOOK_SECRET` is the secret `createWebhook` returned.
 */

declare(strict_types=1);

use Ecoparcel\Sdk\Exception\WebhookVerificationException;
use Ecoparcel\Sdk\Webhook;

require __DIR__ . '/../autoload.php';

/** Act on the events you need and ignore the rest. */
function handleEvent(object $event): void
{
    $line = match ($event->type) {
        'label.ready' => "{$event->data->id}: the label can be downloaded",
        'tracking.updated' => "{$event->data->order_id}: {$event->data->status}",
        'order.delivered' => "{$event->data->order_id}: delivered",
        default => null,
    };
    if ($line !== null) {
        error_log($line);
    }
}

try {
    $event = Webhook::verify(file_get_contents('php://input'), getallheaders(), (string) getenv('ECOPARCEL_WEBHOOK_SECRET'));
} catch (WebhookVerificationException) {
    http_response_code(400);
    exit;
}

/** Keep these ids in your database: the same event can arrive more than once. */
$handled = sys_get_temp_dir() . '/ecoparcel-' . hash('sha256', $_SERVER['HTTP_WEBHOOK_ID']);
if (!is_file($handled)) {
    handleEvent($event);
    touch($handled);
}
http_response_code(200);
