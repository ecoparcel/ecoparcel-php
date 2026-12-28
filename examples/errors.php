<?php

/** Handle each refusal by its class. With a production key this buys a real shipment. */

declare(strict_types=1);

use Ecoparcel\Sdk\Client;
use Ecoparcel\Sdk\Exception\ApiException;
use Ecoparcel\Sdk\Exception\PaymentException;
use Ecoparcel\Sdk\Exception\PriceChangedException;
use Ecoparcel\Sdk\Exception\RateLimitException;
use Ecoparcel\Sdk\Exception\TransportException;
use Ecoparcel\Sdk\Exception\ValidationException;

require __DIR__ . '/../autoload.php';

const ORDER = [
    'shipper' => [
        'contact_name' => 'Carlos Moreno',
        'address' => 'Calle Mayor 5',
        'city' => 'Madrid',
        'postcode' => '28013',
        'country' => 'ES',
        'phone' => '+34910000000',
        'email' => 'shop@example.com',
    ],
    'consignee' => [
        'contact_name' => 'Erika Mustermann',
        'address' => 'Invalidenstr. 117',
        'city' => 'Berlin',
        'postcode' => '10115',
        'country' => 'DE',
        'phone' => '+4930000000',
        'email' => 'erika@example.com',
    ],
    'parcels' => [['weight' => 2, 'length' => 30, 'width' => 20, 'height' => 10, 'description' => 'Books', 'value' => '45.00']],
    'currency' => 'EUR',
    'reference' => '1042',
    'expected_total' => '12.40',
    'pay' => true,
];

/** Order, or say what to do next. */
function orderOrExplain(Client $client): string
{
    try {
        $order = $client->createOrder(...ORDER);
        return "{$order->id} is {$order->status}.";
    } catch (ValidationException $error) {
        $problems = array_map(static fn (array $problem): string => "{$problem['field']}: {$problem['message']}", $error->errors);
        return implode("\n", $problems) ?: $error->getMessage();
    } catch (PriceChangedException $error) {
        return "Nothing was charged. The price is now {$error->details['total']} EUR: ask before you pay it.";
    } catch (PaymentException $error) {
        return "Not paid. {$error->getMessage()}";
    } catch (RateLimitException $error) {
        return 'Too many requests. Run this again in ' . ($error->retryAfter ?? 60) . ' seconds.';
    } catch (TransportException) {
        return 'No answer. Run this again: the same reference does not order twice.';
    } catch (ApiException $error) {
        return "{$error->errorCode}: {$error->getMessage()} Request id for support: {$error->requestId}";
    }
}

echo orderOrExplain(new Client(getenv('ECOPARCEL_API_KEY') ?: null)), "\n";
