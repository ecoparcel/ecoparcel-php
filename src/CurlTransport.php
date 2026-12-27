<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk;

use Ecoparcel\Sdk\Exception\TimeoutException;
use Ecoparcel\Sdk\Exception\TransportException;

/** @internal Sends one request with the cURL extension. Redirects are never followed, so the key stays with the API. */
final class CurlTransport
{
    /** @param array<string, string> $headers */
    public static function send(string $method, string $url, array $headers, ?string $body, int $timeout): Response
    {
        $received = [];
        $handle = curl_init($url);
        $options = [
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => array_map(static fn (string $name, string $value): string => "$name: $value", array_keys($headers), $headers),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_HEADERFUNCTION => self::collectHeaders($received),
        ];
        if ($body !== null || $method === 'POST') {
            $options[CURLOPT_POSTFIELDS] = $body ?? '';
        }
        curl_setopt_array($handle, $options);
        $answer = curl_exec($handle);
        if (!is_string($answer)) {
            $class = curl_errno($handle) === CURLE_OPERATION_TIMEDOUT ? TimeoutException::class : TransportException::class;
            throw new $class('No answer from the API: ' . curl_error($handle));
        }
        return new Response(curl_getinfo($handle, CURLINFO_RESPONSE_CODE), $answer, $received);
    }

    /** @param array<string, string> $received */
    private static function collectHeaders(array &$received): \Closure
    {
        return static function (\CurlHandle $handle, string $line) use (&$received): int {
            if (str_starts_with($line, 'HTTP/')) {
                $received = [];
            } elseif (str_contains($line, ':')) {
                [$name, $value] = explode(':', $line, 2);
                $received[strtolower(trim($name))] = trim($value);
            }
            return strlen($line);
        };
    }
}
