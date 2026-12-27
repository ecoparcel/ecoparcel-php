<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk;

use Ecoparcel\Sdk\Api\Operations;
use Ecoparcel\Sdk\Exception\InvalidResponseException;

/**
 * Every operation of the Ecoparcel API. Without a key only the public operations answer.
 *
 * $timeout is seconds per attempt and also the longest wait before a retry. Keep it above 60: createOrder and payOrder
 * wait that long for the label. Reads, and writes with an Idempotency-Key, are sent again up to $retries times after
 * a 429, a 5xx or a network failure.
 */
final class Client extends Operations
{
    private const METHODS = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'];
    private const API_PATH = '~\A/api/(?:[A-Za-z0-9._\~!$&\'()*+,;=:@/-]|%[0-9A-Fa-f]{2})*\z~';
    private const DOT_SEGMENT = '~(?:/|%2f|%5c)(?:\.|%2e){1,2}(?:/|%2f|%5c|\z)~i';

    /**
     * @param null|callable(string, string, array<string, string>, string|null, int): Response $transport Replaces cURL.
     * @param null|callable(int): void $sleep Replaces usleep.
     */
    public function __construct(
        #[\SensitiveParameter] ?string $apiKey = null,
        string $baseUrl = 'https://www.ecoparcel.eu',
        int $timeout = 90,
        int $retries = 2,
        ?callable $transport = null,
        ?callable $sleep = null,
    ) {
        parent::__construct(new Connection($apiKey, $baseUrl, $timeout, $retries, $transport, $sleep));
    }

    /**
     * Call any API path and return its JSON, or null for an empty answer. SDK versioning does not cover these answers.
     *
     * No Idempotency-Key is added here. Pass one only where the operation documents it: it also allows retries of the write.
     *
     * @param array<string, mixed> $query A list repeats its name.
     */
    public function request(
        string $method,
        string $path,
        array $query = [],
        mixed $body = null,
        ?string $idempotencyKey = null,
        ?int $timeout = null,
        ?int $retries = null,
    ): mixed {
        if (!in_array($method, self::METHODS, true) || !preg_match(self::API_PATH, $path) || preg_match(self::DOT_SEGMENT, $path)) {
            throw new \InvalidArgumentException('Expected a method and a percent-encoded path under /api/ without a query, fragment or dot segments.');
        }
        $response = $this->connection->send($method, $path, $query, $body, idempotencyKey: $idempotencyKey, timeout: $timeout, retries: $retries);
        try {
            return $response->body === '' ? null : json_decode($response->body, false, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $error) {
            throw new InvalidResponseException("HTTP {$response->status} without JSON.", $response->status, $error);
        }
    }
}
