<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk;

/** @internal One HTTP answer. Header names are lowercase. */
final class Response
{
    /** @param array<string, string> $headers */
    public function __construct(public readonly int $status, public readonly string $body, public readonly array $headers)
    {
    }

    public function isSuccess(): bool
    {
        return $this->status >= 200 && $this->status < 300;
    }

    /** How long the API asks to wait, in seconds. RateLimit-Reset is on every answer and only counts on a 429. */
    public function serverWait(): ?int
    {
        return self::seconds($this->headers['retry-after'] ?? '')
            ?? ($this->status === 429 ? self::seconds($this->headers['ratelimit-reset'] ?? '') : null);
    }

    private static function seconds(string $value): ?int
    {
        if (preg_match('/\A\d{1,9}\z/', $value)) {
            return (int) $value;
        }
        $moment = $value === '' ? false : strtotime($value);
        return $moment === false ? null : max(0, $moment - time());
    }
}
