<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk;

use Ecoparcel\Sdk\Api\Facts;
use Ecoparcel\Sdk\Exception\WebhookVerificationException;

/** Checks that a webhook really comes from Ecoparcel (Standard Webhooks, HMAC-SHA256). */
final class Webhook
{
    /**
     * Return the event of a genuine delivery, or throw WebhookVerificationException.
     *
     * Pass the raw request body (php://input). An event type this version does not know comes back as stdClass.
     *
     * @param array<string, string> $headers As getallheaders() gives them.
     */
    public static function verify(
        string $body,
        array $headers,
        #[\SensitiveParameter] string $secret,
        int $tolerance = 300,
        ?int $now = null,
    ): object {
        $key = self::signingKey($secret);
        $headers = array_change_key_case($headers);
        $timestamp = $headers['webhook-timestamp'] ?? '';
        if (!preg_match('/\A\d{1,12}\z/', $timestamp) || abs(($now ?? time()) - (int) $timestamp) > $tolerance) {
            throw new WebhookVerificationException('The webhook timestamp is missing or outside the tolerance.');
        }
        $signed = ($headers['webhook-id'] ?? '') . ".$timestamp.$body";
        self::requireSignature('v1,' . base64_encode(hash_hmac('sha256', $signed, $key, true)), $headers['webhook-signature'] ?? '');
        return self::event($body);
    }

    /** An empty key would accept anyone's signature. */
    private static function signingKey(#[\SensitiveParameter] string $secret): string
    {
        $key = base64_decode(preg_replace('/\Awhsec_/', '', $secret), true);
        if ($key === false || strlen($key) < 16) {
            throw new \InvalidArgumentException('Expected the whsec_ secret of the webhook endpoint.');
        }
        return $key;
    }

    private static function requireSignature(string $expected, string $signatures): void
    {
        foreach (explode(' ', $signatures) as $signature) {
            if (hash_equals($expected, $signature)) {
                return;
            }
        }
        throw new WebhookVerificationException('No webhook signature matches.');
    }

    private static function event(string $body): object
    {
        $event = json_decode($body);
        if (!$event instanceof \stdClass || !is_string($event->type ?? null)) {
            throw new WebhookVerificationException('The webhook body is not an event.');
        }
        $class = Facts::WEBHOOK_EVENTS[$event->type] ?? null;
        try {
            return $class === null ? $event : $class::fromWire($event);
        } catch (\TypeError $error) {
            throw new WebhookVerificationException('The webhook body does not match its event type.', 0, $error);
        }
    }
}
