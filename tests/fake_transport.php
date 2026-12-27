<?php

/** Loaded before a recipe that run.php starts as its own process: takes the place of cURL, which Client offers no other way to replace from outside. */

declare(strict_types=1);

namespace Ecoparcel\Sdk;

require dirname(__DIR__) . '/autoload.php';

final class CurlTransport
{
    /** Answer with the next line of `replies` in the working folder and add the request to `sent`. */
    public static function send(string $method, string $url, array $headers, ?string $body, int $timeout): Response
    {
        static $replies = null;
        $replies ??= file('replies');
        file_put_contents('sent', json_encode([$method, $url, $headers, $body]) . "\n", FILE_APPEND);
        [$status, $content, $answerHeaders] = json_decode(array_shift($replies) ?? throw new \RuntimeException("Unexpected request $method $url"), true);
        return new Response($status, base64_decode($content), $answerHeaders);
    }
}
