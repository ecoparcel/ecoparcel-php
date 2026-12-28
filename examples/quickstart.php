<?php

/** Create an order, pay for it and save the label. With a production key this buys a real shipment. */

declare(strict_types=1);

require __DIR__ . '/../autoload.php';

// quickstart:start
use Ecoparcel\Sdk\Client;

$client = new Client(getenv('ECOPARCEL_API_KEY') ?: null);
$order = $client->createOrder(
    shipper: [
        'contact_name' => 'Carlos Moreno',
        'address' => 'Calle Mayor 5',
        'city' => 'Madrid',
        'postcode' => '28013',
        'country' => 'ES',
        'phone' => '+34910000000',
        'email' => 'shop@example.com',
    ],
    consignee: [
        'contact_name' => 'Erika Mustermann',
        'address' => 'Invalidenstr. 117',
        'city' => 'Berlin',
        'postcode' => '10115',
        'country' => 'DE',
        'phone' => '+4930000000',
        'email' => 'erika@example.com',
    ],
    parcels: [['weight' => 2, 'length' => 30, 'width' => 20, 'height' => 10, 'description' => 'Books', 'value' => '45.00']],
    currency: 'EUR',
    reference: '1042',
    pay: true,
);
if ($order->label !== null) {
    file_put_contents("{$order->id}.pdf", base64_decode($order->label));
}
echo "{$order->id} {$order->status} {$order->price->total} {$order->tracking_url}\n";
// quickstart:end
