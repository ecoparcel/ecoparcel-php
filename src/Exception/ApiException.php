<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Exception;

use Ecoparcel\Sdk\Response;

/** The API refused the call. Branch on the class, or on errorCode for one exact reason. */
class ApiException extends EcoparcelException
{
    private const BY_CODE = [
        'idempotency_conflict' => IdempotencyException::class,
        'idempotency_in_progress' => IdempotencyException::class,
        'price_changed' => PriceChangedException::class,
    ];
    private const BY_STATUS = [
        400 => BadRequestException::class,
        401 => AuthenticationException::class,
        402 => PaymentException::class,
        403 => PermissionDeniedException::class,
        404 => NotFoundException::class,
        409 => ConflictException::class,
        422 => ValidationException::class,
        429 => RateLimitException::class,
    ];
    public readonly string $errorCode;
    public readonly ?string $field;
    /** @var list<array{field: string, message: string}> Every wrong or missing field. */
    public readonly array $errors;
    public readonly ?string $requestId;
    /** @var array<string, mixed> */
    public readonly array $details;

    /** @param array<string, mixed> $error The error object of the envelope. */
    final public function __construct(public readonly int $status, array $error, public readonly ?int $retryAfter = null)
    {
        $this->errorCode = $error['code'] ?? 'unexpected_response';
        $this->field = $error['field'] ?? null;
        $this->errors = $error['errors'] ?? [];
        $this->requestId = $error['request_id'] ?? null;
        $this->details = $error['details'] ?? [];
        parent::__construct($error['message'] ?? "HTTP $status without an error body.", $status);
    }

    /** @internal A code this version does not know falls back to its status. */
    public static function fromResponse(Response $response): self
    {
        $body = json_decode($response->body, true);
        $error = is_array($body) && is_string($body['error']['code'] ?? null) ? $body['error'] : [];
        $error['request_id'] ??= $response->headers['request-id'] ?? null;
        $class = self::BY_CODE[$error['code'] ?? '']
            ?? self::BY_STATUS[$response->status]
            ?? ($response->status >= 500 ? ServerException::class : self::class);
        return new $class($response->status, $error, $response->serverWait());
    }
}
