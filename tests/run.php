<?php

/** Replay the shared fixtures through the public methods, offline. Plain PHP: no Composer and no test framework. */

declare(strict_types=1);

use Ecoparcel\Sdk\Client;
use Ecoparcel\Sdk\CurlTransport;
use Ecoparcel\Sdk\Exception\ApiException;
use Ecoparcel\Sdk\Exception\InvalidResponseException;
use Ecoparcel\Sdk\Exception\PermissionDeniedException;
use Ecoparcel\Sdk\Exception\RateLimitException;
use Ecoparcel\Sdk\Exception\ServerException;
use Ecoparcel\Sdk\Exception\TimeoutException;
use Ecoparcel\Sdk\Exception\WebhookVerificationException;
use Ecoparcel\Sdk\Pagination;
use Ecoparcel\Sdk\Response;
use Ecoparcel\Sdk\Webhook;

require dirname(__DIR__) . '/autoload.php';
set_error_handler(static fn (int $level, string $message) => throw new ErrorException($message));

const CONTRACT = __DIR__ . '/../contract/';

function check(mixed $actual, mixed $expected, string $what): void
{
    if ($actual !== $expected) {
        throw new RuntimeException("$what\n  expected " . var_export($expected, true) . "\n  got      " . var_export($actual, true));
    }
}

/** @param class-string<Throwable> $class */
function checkThrows(string $class, callable $run, string $what): Throwable
{
    try {
        $run();
    } catch (Throwable $error) {
        check($error::class, $class, "$what: {$error->getMessage()}");
        return $error;
    }
    throw new RuntimeException("$what: expected $class");
}

function readContract(string $name): mixed
{
    return json_decode(file_get_contents(CONTRACT . $name), false, 512, JSON_THROW_ON_ERROR);
}

/** JSON values with keys in one order and one number type, so two documents compare by content. */
function canonical(mixed $value): mixed
{
    $value = is_object($value) ? get_object_vars($value) + ['{}' => true] : $value;
    if (is_array($value)) {
        array_is_list($value) || ksort($value);
        return array_map(canonical(...), $value);
    }
    return is_int($value) ? (float) $value : $value;
}

function wire(mixed $value): mixed
{
    return canonical(json_decode(json_encode($value, JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION)));
}

/** What a typed answer must hold: the body, and what the fields it leaves out read as. */
function withAbsent(?object $body, object $fixture): mixed
{
    return canonical($body === null ? null : (object) ((array) $body + (array) ($fixture->absent ?? [])));
}

/** The same for an event, whose fields are in `data`. */
function withAbsentData(object $vector): mixed
{
    $event = json_decode($vector->body);
    $event->data = (object) ((array) $event->data + (array) ($vector->absent ?? []));
    return canonical($event);
}

function pascalCase(string $name): string
{
    return str_replace('_', '', ucwords($name, '_'));
}

function fixtureResponse(object $response): Response
{
    $body = isset($response->file) ? base64_decode($response->file) : (isset($response->body) ? json_encode($response->body) : '');
    return new Response($response->status, $body, array_change_key_case((array) $response->headers));
}

/** A client that records requests and waits, and gets these answers in turn. */
function makeClient(array $replies, ?ArrayObject $sent = null, ?ArrayObject $waits = null, mixed ...$options): Client
{
    $transport = static function (string $method, string $url, array $headers, ?string $body, int $timeout) use (&$replies, $sent): Response {
        $sent?->append(compact('method', 'url', 'headers', 'body'));
        $reply = array_shift($replies) ?? throw new RuntimeException("Unexpected request $method $url");
        return $reply instanceof Throwable ? throw $reply : $reply;
    };
    return new Client(...$options + ['apiKey' => 'ecp_test_fixture'], transport: $transport, sleep: static fn (int $wait) => $waits?->append($wait));
}

/** Call the method a fixture is about, the way a user would. */
function callCase(Client $client, object $case): mixed
{
    $body = json_decode(json_encode($case->request->body ?? []), true);
    $key = isset($case->request->idempotencyKey) ? ['idempotencyKey' => $case->request->idempotencyKey] : [];
    return $client->{lcfirst(pascalCase($case->operationId))}(...$case->arguments, ...(array) $case->options + $body + $key);
}

function checkRequest(array $sent, object $expected, string $name): void
{
    [$path, $query] = explode('?', $sent['url'] . '?');
    $pairs = array_map(static fn (string $pair) => array_map(rawurldecode(...), explode('=', $pair)), $query === '' ? [] : explode('&', $query));
    $wanted = $expected->query;
    sort($pairs);
    sort($wanted);
    check([$sent['method'], $path, $pairs], [$expected->method, "https://www.ecoparcel.eu{$expected->path}", $wanted], "$name request");
    check($sent['headers']['Authorization'], 'Bearer ecp_test_fixture', "$name key");
    check($sent['headers']['Idempotency-Key'] ?? null, $expected->idempotencyKey ?? null, "$name Idempotency-Key");
    check($sent['body'] === null ? null : canonical(json_decode($sent['body'])), isset($expected->body) ? canonical($expected->body) : null, "$name body");
}

function checkError(ApiException $error, object $response, string $name): void
{
    $fields = [$error->errorCode, $error->getMessage(), $error->field, $error->requestId, $error->status];
    $wanted = $response->body->error;
    check($fields, [$wanted->code, $wanted->message, $wanted->field, $wanted->request_id, $response->status], $name);
    check([$error->errors, $error->details], json_decode(json_encode([$wanted->errors, $wanted->details]), true), "$name errors and details");
}

function exceptionClass(string $family): string
{
    return 'Ecoparcel\\Sdk\\Exception\\' . preg_replace('/Error\z/', 'Exception', $family);
}

$tests = [];

$tests['shared cases'] = static function (): void {
    $covered = [];
    foreach (glob(CONTRACT . 'cases/*.json') as $file) {
        $name = basename($file);
        $case = readContract("cases/$name");
        $covered[$case->operationId] = true;
        $sent = new ArrayObject();
        $client = makeClient(array_map(fixtureResponse(...), $case->responses), $sent);
        $last = end($case->responses);
        if (isset($case->error)) {
            checkError(checkThrows(exceptionClass($case->error), static fn () => callCase($client, $case), $name), $last, $name);
        } else {
            $result = callCase($client, $case);
            isset($last->file) ? check($result, base64_decode($last->file), $name) : check(wire($result), withAbsent($last->body ?? null, $last), $name);
        }
        check(count($sent), $case->attempts, "$name attempts");
        foreach ($sent as $request) {
            checkRequest($request, $case->request, $name);
        }
    }
    check(array_diff_key((array) readContract('operations.json'), $covered), [], 'operations without a case');
};

$tests['every error code throws its family'] = static function (): void {
    foreach (readContract('errors.json') as $code => $error) {
        $client = makeClient([new Response($error->status, json_encode(['error' => ['code' => $code]]), [])], retries: 0);
        checkThrows(exceptionClass($error->family), static fn () => $client->getBalance(), $code);
    }
};

$tests['a write without a given key gets one and keeps it across retries'] = static function (): void {
    $sent = new ArrayObject();
    $client = makeClient(array_fill(0, 3, new TimeoutException('no answer')), $sent);
    $pay = static fn () => $client->payOrder('K7M2QX', expected_total: '12.40');
    $error = checkThrows(TimeoutException::class, $pay, 'timeout');
    $keys = array_unique(array_map(static fn (array $request) => $request['headers']['Idempotency-Key'], (array) $sent));
    check([count($sent), $keys], [3, [$error->idempotencyKey]], 'one key');
    check(preg_match('/\A[0-9a-f]{32}\z/', $error->idempotencyKey), 1, 'key format');
};

$tests['a timeout of a write without a key is not repeated'] = static function (): void {
    $sent = new ArrayObject();
    $client = makeClient([new TimeoutException('no answer')], $sent);
    $create = static fn () => $client->createWebhook(url: 'https://shop.example.com/hook', events: ['label.ready']);
    checkThrows(TimeoutException::class, $create, 'timeout');
    check(count($sent), 1, 'one attempt');
};

$tests['only the arguments you give are sent'] = static function (): void {
    $sent = new ArrayObject();
    $client = makeClient([success('update_order'), success('pay_order')], $sent);
    $client->updateOrder('K7M2QX', add_ons: [], variant: null);
    $client->payOrder('K7M2QX');
    check(array_column((array) $sent, 'body'), ['{"add_ons":[]}', '{}'], 'bodies');
};

$tests['waits as long as the API asks but never longer than the timeout'] = static function (): void {
    $limited = ['ratelimit-reset' => '7'];
    foreach ([[429, $limited, 7_000_000], [503, ['retry-after' => '4'], 4_000_000], [502, $limited, null]] as [$status, $headers, $expected]) {
        $waits = new ArrayObject();
        makeClient([new Response($status, '', $headers), new Response(200, '{"items":[]}', [])], waits: $waits)->listWebhooks();
        check($expected === null ? $waits[0] < 1_000_000 : $waits[0] === $expected, true, "wait after $status");
    }
    $client = makeClient([new Response(429, '', $limited)], timeout: 5);
    check(checkThrows(RateLimitException::class, static fn () => $client->listWebhooks(), 'long wait')->retryAfter, 7, 'retryAfter');
};

$tests['answers that are not the contract'] = static function (): void {
    foreach ([
        [200, '<html>', InvalidResponseException::class],
        [200, '{"items":5}', InvalidResponseException::class],
        [200, '{}', InvalidResponseException::class],
        [302, '', ApiException::class],
        [403, '<html>blocked</html>', PermissionDeniedException::class],
        [403, '{"error":{"code":1010}}', PermissionDeniedException::class],
    ] as [$status, $body, $class]) {
        checkThrows($class, static fn () => makeClient([new Response($status, $body, [])])->listWebhooks(), "$status $body");
    }
    check(makeClient([new Response(200, '{"items":[],"later":1}', [])])->listWebhooks()->items, [], 'unknown fields are ignored');
};

$tests['request reaches any API path and no other'] = static function (): void {
    $sent = new ArrayObject();
    $busy = new Response(503, '', []);
    $client = makeClient([$busy, new Response(200, '[1]', []), new Response(204, '', []), $busy], $sent);
    check($client->request('GET', '/api/v2/later', ['a' => 'b c', 'open' => true, 'skip' => null]), [1], 'list');
    check($sent[1]['url'], 'https://www.ecoparcel.eu/api/v2/later?a=b%20c&open=true', 'query');
    check($client->request('POST', '/api/v2/later', body: ['x' => null], idempotencyKey: 'mine'), null, 'empty answer');
    checkThrows(ServerException::class, static fn () => $client->request('POST', '/api/v2/later'), 'write without a key');
    foreach (['https://other.example.com/api/x', '//other.example.com/api/x', '/other', '/api/../admin', '/api/%2e%2E/admin', '/api/x?a=1', "/api/x\n"] as $path) {
        checkThrows(InvalidArgumentException::class, static fn () => $client->request('GET', $path), $path);
    }
    foreach (['', '.', '..'] as $id) {
        checkThrows(InvalidArgumentException::class, static fn () => $client->getOrder($id), "id '$id'");
    }
    $pay = static fn () => $client->payOrder('K7M2QX', idempotencyKey: '');
    checkThrows(InvalidArgumentException::class, $pay, 'empty key');
    check(count($sent), 4, 'requests');
};

$tests['configuration'] = static function (): void {
    foreach ([['apiKey' => ''], ['apiKey' => 'a b'], ['baseUrl' => 'http://www.ecoparcel.eu'], ['baseUrl' => 'https://user@example.com'],
        ['baseUrl' => 'https://example.com/api'], ['timeout' => 0], ['retries' => 9]] as $options) {
        checkThrows(InvalidArgumentException::class, static fn () => new Client(...$options), json_encode($options));
    }
    $sent = new ArrayObject();
    makeClient([new Response(200, '{"items":[]}', [])], $sent, apiKey: null, baseUrl: 'http://localhost:8000')->listWebhooks();
    check([$sent[0]['url'], isset($sent[0]['headers']['Authorization'])], ['http://localhost:8000/api/v2/webhooks', false], 'visitor');
    check(str_contains(print_r(new Client('ecp_live_secret'), true), 'ecp_live_secret'), false, 'the key stays out of dumps');
};

$tests['pagination reads every page'] = static function (): void {
    $row = readContract('cases/list_orders.json')->responses[0]->body->items[0];
    $sent = new ArrayObject();
    $pages = array_map(static fn (int $size) => new Response(200, json_encode(['items' => array_fill(0, $size, $row), 'count' => 130]), []), [100, 30]);
    $client = makeClient($pages, $sent);
    $rows = iterator_to_array(Pagination::all(static fn (int $limit, int $offset) => $client->listOrders(limit: $limit, offset: $offset)), false);
    check([count($rows), $rows[0]->id], [130, $row->id], 'rows');
    check(array_map(static fn (array $request) => parse_url($request['url'], PHP_URL_QUERY), (array) $sent), ['limit=100&offset=0', 'limit=100&offset=100'], 'pages');
};

$tests['webhook vectors'] = static function (): void {
    $shared = readContract('webhooks.json');
    foreach ($shared->vectors as $vector) {
        $verify = static fn () => Webhook::verify($vector->body, (array) $vector->headers, $shared->secret, now: $shared->now);
        $vector->valid ? check(wire($verify()), withAbsentData($vector), $vector->name) : checkThrows(WebhookVerificationException::class, $verify, $vector->name);
    }
    foreach (['', 'whsec_', 'whsec_***'] as $secret) {
        checkThrows(InvalidArgumentException::class, static fn () => Webhook::verify('{}', [], $secret), "secret '$secret'");
    }
};

/** cURL is ours to configure here, so one real exchange over loopback: a child process answers a single connection. */
$tests['curl transport'] = static function (): void {
    $answerOnce = '$s = stream_socket_server("tcp://127.0.0.1:0"); echo stream_socket_get_name($s, false), "\n"; $c = stream_socket_accept($s, 10); $r = "";'
        . 'while (!str_contains($r, "\r\n\r\n") || !str_ends_with($r, "body!")) { $r .= fread($c, 8192); }'
        . 'fwrite($c, "HTTP/1.1 302 Found\r\nLocation: http://127.0.0.1:1/\r\nRequest-Id: req_1\r\nConnection: close\r\nContent-Length: 2\r\n\r\nok"); echo $r;';
    $child = proc_open([PHP_BINARY, '-r', $answerOnce], [1 => ['pipe', 'w']], $pipes);
    $address = trim(fgets($pipes[1]));
    $response = CurlTransport::send('PATCH', "http://$address/api/v2/x?a=1", ['X-Test' => 'yes'], 'a body!', 5);
    $received = stream_get_contents($pipes[1]);
    proc_close($child);
    check([$response->status, $response->body, $response->headers['request-id']], [302, 'ok', 'req_1'], 'answer, redirect not followed');
    check([str_starts_with($received, "PATCH /api/v2/x?a=1 HTTP/1.1\r\n"), str_contains($received, "\r\nX-Test: yes\r\n")], [true, true], 'request');
    checkThrows(Ecoparcel\Sdk\Exception\TransportException::class, static fn () => CurlTransport::send('GET', "http://$address/", [], null, 5), 'nobody listens');
};

/** The first answer of a fixture. */
function success(string $name): Response
{
    return fixtureResponse(readContract("cases/$name.json")->responses[0]);
}

/** The error envelope of one code. */
function refused(string $code, array $details = [], array $headers = [], array $errors = []): Response
{
    $error = readContract('errors.json')->$code;
    $body = ['error' => ['code' => $code, 'message' => $error->message, 'errors' => $errors, 'details' => (object) $details]];
    return new Response($error->status, json_encode($body), $headers);
}

/**
 * Run the file as a user does, with only the network replaced, and return what it prints and the requests it sent.
 *
 * @param list<string> $arguments
 * @param list<Response> $replies
 * @return array{string, list<array>, list<string>} The last one is the names of the files it wrote.
 */
function runRecipe(string $name, array $arguments, array $replies): array
{
    $folder = sys_get_temp_dir() . '/recipe-' . bin2hex(random_bytes(8));
    mkdir($folder);
    file_put_contents("$folder/replies", implode("\n", array_map(
        static fn (Response $reply) => json_encode([$reply->status, base64_encode($reply->body), $reply->headers]),
        $replies,
    )));
    $command = [PHP_BINARY, '-d', 'auto_prepend_file=' . __DIR__ . '/fake_transport.php', dirname(__DIR__) . "/examples/$name.php", ...$arguments];
    $child = proc_open($command, [1 => ['pipe', 'w']], $pipes, $folder, ['ECOPARCEL_API_KEY' => 'ecp_test_fixture']);
    $printed = stream_get_contents($pipes[1]);
    proc_close($child);
    $sent = array_map(static fn (string $line) => json_decode($line, true), file("$folder/sent"));
    $written = array_map(static fn (string $file) => basename($file) . ' ' . base64_encode(file_get_contents($file)), glob("$folder/*.pdf"));
    array_map(unlink(...), glob("$folder/*"));
    rmdir($folder);
    return [$printed, $sent, $written];
}

$tests['recipes'] = static function (): void {
    $create = 'POST /api/v2/orders';
    $locker = 'to Locker Invalidenstr., Invalidenstr. 50, Berlin';
    $chosen = ['shipper_point' => '90211', 'consignee_point' => '184223', 'expected_total' => '12.40'];
    $problems = [['field' => 'parcels.0.value', 'message' => 'Missing.'], ['field' => 'consignee.city', 'message' => 'Missing.']];
    $ordered = [[$create, true, ['reference' => '1042', 'expected_total' => '12.40', 'pay' => true]]];
    foreach ([
        ['quickstart', [], [success('create_order')], [[$create, true, ['reference' => '1042', 'pay' => true]]],
            "K7M2QX new 12.40 https://www.ecoparcel.eu/tracking/K7M2QX/\n", ['K7M2QX.pdf JVBERi0xLjcK']],
        ['quote', [], [success('get_quote')], [['POST /api/v2/quotes', false, ['consignee' => ['country' => 'DE', 'postcode' => '10115']]]],
            "door_to_door economy: 12.40 EUR, 2-4 working days\nlocker_to_locker: A parcel is heavier than we take.\n"],
        ['parcel_locker', [], [success('create_order.draft'), success('list_service_points'), success('pay_order.locker')],
            [[$create, true, ['transportation_type' => 'locker_to_locker']], ['GET /api/v2/service-points?order=K7M2QX', false, []],
                ['POST /api/v2/orders/K7M2QX/pay', true, $chosen]],
            "K7M2QX new: $locker\n"],
        ['track', ['K7M2QX'], [success('get_tracking')], [['GET /api/v2/tracking/K7M2QX', false, []]],
            "K7M2QX01 in_transit: Parcel arrived at the sorting centre\n"],
        ['track', ['K7M2QX', '10115'], [success('get_tracking')], [['GET /api/v2/tracking/K7M2QX?postcode=10115', false, []]],
            "K7M2QX01 in_transit: Parcel arrived at the sorting centre\n"],
        ['errors', [], [refused('validation_error', errors: $problems)], $ordered, "parcels.0.value: Missing.\nconsignee.city: Missing.\n"],
        ['errors', [], [refused('price_changed', ['total' => '13.10'])], $ordered,
            "Nothing was charged. The price is now 13.10 EUR: ask before you pay it.\n"],
        ['errors', [], [refused('rate_limited', headers: ['retry-after' => '120'])], $ordered, "Too many requests. Run this again in 120 seconds.\n"],
    ] as $recipe) {
        [$name, $arguments, $replies, $requests, $expected] = $recipe;
        [$printed, $sent, $written] = runRecipe($name, $arguments, $replies);
        check($written, $recipe[5] ?? [], "$name files");
        check($printed, $expected, "$name prints");
        check(array_map(static fn (array $request) => "$request[0] " . substr($request[1], strlen('https://www.ecoparcel.eu')), $sent), array_column($requests, 0), "$name calls");
        foreach ($requests as $position => [$line, $key, $fields]) {
            [, , $headers, $body] = $sent[$position];
            check(isset($headers['Idempotency-Key']), $key, "$name key of $line");
            check(canonical(array_intersect_key(json_decode($body ?? '{}', true), $fields)), canonical($fields), "$name body of $line");
        }
    }
};

/** The recipe is an endpoint, so PHP's own web server runs it on loopback. */
$tests['the webhook recipe handles a genuine event once and refuses a forged one'] = static function (): void {
    [$secret, $now, $id] = [str_repeat('k', 24), (string) time(), 'evt_' . bin2hex(random_bytes(8))];
    $body = current(array_filter(readContract('webhooks.json')->vectors, static fn (object $vector) => $vector->name === 'label.ready'))->body;
    $genuine = ['webhook-id' => $id, 'webhook-timestamp' => $now, 'webhook-signature' => 'v1,' . base64_encode(hash_hmac('sha256', "$id.$now.$body", $secret, true))];
    $address = '127.0.0.1:' . random_int(20000, 60000);
    $command = [PHP_BINARY, '-S', $address, dirname(__DIR__) . '/examples/webhooks.php'];
    $server = proc_open($command, [2 => ['pipe', 'w']], $pipes, null, ['ECOPARCEL_WEBHOOK_SECRET' => 'whsec_' . base64_encode($secret)]);
    fgets($pipes[2]);
    $statuses = array_map(
        static fn (array $headers) => CurlTransport::send('POST', "http://$address/", $headers, $body, 5)->status,
        [$genuine, $genuine, ['webhook-signature' => 'v1,AAAA'] + $genuine],
    );
    proc_terminate($server);
    $log = stream_get_contents($pipes[2]);
    proc_close($server);
    unlink(sys_get_temp_dir() . '/ecoparcel-' . hash('sha256', $id));
    check([$statuses, substr_count($log, 'K7M2QX: the label can be downloaded')], [[200, 200, 400], 1], 'statuses and handled events');
};

$failed = 0;
foreach ($tests as $name => $test) {
    try {
        $test();
        echo "ok      $name\n";
    } catch (Throwable $error) {
        $failed++;
        echo "FAILED  $name\n  {$error->getMessage()}\n  {$error->getFile()}:{$error->getLine()}\n";
    }
}
printf("PHP %s: %d tests, %d failed, %d shared cases\n", PHP_VERSION, count($tests), $failed, count(glob(CONTRACT . 'cases/*.json')));
exit($failed === 0 ? 0 : 1);
