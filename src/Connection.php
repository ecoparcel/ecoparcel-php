<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk;

use Ecoparcel\Sdk\Api\Facts;
use Ecoparcel\Sdk\Exception\ApiException;
use Ecoparcel\Sdk\Exception\EcoparcelException;
use Ecoparcel\Sdk\Exception\InvalidResponseException;
use Ecoparcel\Sdk\Exception\TransportException;

/** @internal Auth, retries, idempotency keys and decoding for every operation. */
final class Connection
{
    private const IDEMPOTENT_METHODS = ['GET', 'PUT', 'DELETE'];
    private const RETRY_STATUSES = [429, 500, 502, 503, 504];
    private readonly string $origin;
    /** @var array<string, string> */
    private readonly array $headers;
    private readonly \Closure $transport;
    private readonly \Closure $sleep;

    public function __construct(
        #[\SensitiveParameter] ?string $apiKey,
        string $baseUrl,
        private readonly int $timeout,
        private readonly int $retries,
        ?callable $transport,
        ?callable $sleep,
    ) {
        if ($apiKey !== null && !preg_match('/\A[\x21-\x7e]+\z/', $apiKey)) {
            throw new \InvalidArgumentException('Expected an API key without spaces.');
        }
        self::requireLimits($timeout, $retries);
        $this->origin = self::requireOrigin($baseUrl);
        $this->headers = ['Accept' => 'application/json, */*;q=0.5', 'User-Agent' => 'ecoparcel-php/' . Facts::SDK_VERSION]
            + ($apiKey === null ? [] : ['Authorization' => 'Bearer ' . $apiKey]);
        $this->transport = $transport === null ? CurlTransport::send(...) : $transport(...);
        $this->sleep = $sleep === null ? usleep(...) : $sleep(...);
    }

    /** A key no other write has. */
    public static function newIdempotencyKey(): string
    {
        return bin2hex(random_bytes(16));
    }

    /** Fill the path. An empty or dot value would address another resource. */
    public static function path(string $template, string|int ...$values): string
    {
        foreach ($values as $value) {
            if (in_array((string) $value, ['', '.', '..'], true)) {
                throw new \InvalidArgumentException('Expected a non-empty id.');
            }
            $position = strpos($template, '{');
            $template = substr_replace($template, rawurlencode((string) $value), $position, strpos($template, '}') - $position + 1);
        }
        return $template;
    }

    /**
     * The body of a request: a field that is null is left out.
     *
     * @param array<string, mixed> $fields
     */
    public static function fields(array $fields): object
    {
        return (object) array_filter($fields, static fn (mixed $value): bool => $value !== null);
    }

    /**
     * Send one operation and build its typed result.
     *
     * @template T of object
     * @param callable(\stdClass): T $build
     * @return T
     */
    public function call(callable $build, string $method, string $path, mixed ...$options): object
    {
        $response = $this->send($method, $path, ...$options);
        try {
            return $build(json_decode($response->body, false, 512, JSON_THROW_ON_ERROR));
        } catch (\JsonException | \TypeError $error) {
            throw new InvalidResponseException("HTTP {$response->status} with a body that does not match the contract.", $response->status, $error);
        }
    }

    /**
     * Return the successful response or throw. Every attempt of a write carries the same key.
     *
     * @param array<string, mixed> $query
     * @param bool $readOnly A POST that changes nothing, so it is safe to repeat.
     */
    public function send(
        string $method,
        string $path,
        array $query = [],
        mixed $body = null,
        ?string $idempotencyKey = null,
        bool $readOnly = false,
        ?int $timeout = null,
        ?int $retries = null,
    ): Response {
        self::requireLimits($timeout ??= $this->timeout, $retries ??= $this->retries);
        if ($idempotencyKey === '') {
            throw new \InvalidArgumentException('Expected a non-empty idempotency key.');
        }
        $content = $body === null ? null : json_encode($body, JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION);
        $headers = $this->headers
            + ($content === null ? [] : ['Content-Type' => 'application/json'])
            + ($idempotencyKey === null ? [] : ['Idempotency-Key' => $idempotencyKey]);
        $attempts = in_array($method, self::IDEMPOTENT_METHODS, true) || $readOnly || $idempotencyKey !== null ? $retries + 1 : 1;
        try {
            return $this->attempt([$method, $this->origin . $path . self::query($query), $headers, $content, $timeout], $attempts);
        } catch (EcoparcelException $error) {
            $error->idempotencyKey = $idempotencyKey;
            throw $error;
        }
    }

    /**
     * Send until a success, a refusal that a retry cannot change, or the last attempt.
     *
     * @param array{string, string, array<string, string>, string|null, int} $request
     */
    private function attempt(array $request, int $attempts): Response
    {
        for ($attempt = 0; ; $attempt++) {
            $isLast = $attempt === $attempts - 1;
            $wait = random_int(250_000, 500_000) * 2 ** $attempt;
            try {
                $response = ($this->transport)(...$request);
                if ($response->isSuccess()) {
                    return $response;
                }
                $wait = max($wait, ($response->serverWait() ?? 0) * 1_000_000);
                if ($isLast || !in_array($response->status, self::RETRY_STATUSES, true) || $wait > $request[4] * 1_000_000) {
                    throw ApiException::fromResponse($response);
                }
            } catch (TransportException $error) {
                if ($isLast) {
                    throw $error;
                }
            }
            ($this->sleep)($wait);
        }
    }

    /** @param array<string, mixed> $query */
    private static function query(array $query): string
    {
        $pairs = [];
        foreach ($query as $name => $value) {
            foreach (is_array($value) ? $value : [$value] as $item) {
                if ($item !== null) {
                    $pairs[] = rawurlencode((string) $name) . '=' . rawurlencode(is_bool($item) ? ($item ? 'true' : 'false') : (string) $item);
                }
            }
        }
        return $pairs === [] ? '' : '?' . implode('&', $pairs);
    }

    private static function requireLimits(int $timeout, int $retries): void
    {
        if ($timeout < 1 || $retries < 0 || $retries > 5) {
            throw new \InvalidArgumentException('Expected a positive timeout and zero to five retries.');
        }
    }

    /** HTTPS only, except on this machine. */
    private static function requireOrigin(string $baseUrl): string
    {
        $parts = parse_url($baseUrl) ?: [];
        $host = $parts['host'] ?? '';
        $isLocal = ($parts['scheme'] ?? '') === 'http' && in_array($host, ['localhost', '127.0.0.1'], true);
        $extras = array_intersect(['user', 'pass', 'query', 'fragment'], array_keys($parts));
        if ($host === '' || (($parts['scheme'] ?? '') !== 'https' && !$isLocal) || $extras !== [] || !in_array($parts['path'] ?? '', ['', '/'], true)) {
            throw new \InvalidArgumentException('Expected an https:// address without credentials, path, query or fragment.');
        }
        return rtrim($baseUrl, '/');
    }

    /** Keeps the key out of dumps and logs. */
    public function __debugInfo(): array
    {
        return ['origin' => $this->origin, 'timeout' => $this->timeout, 'retries' => $this->retries];
    }
}
