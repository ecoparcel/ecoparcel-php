<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

use Ecoparcel\Sdk\Connection;

/**
 * Every operation of the API. Name every argument that comes after an id: their order is not stable.
 *
 * @phpstan-type CustomsInput array{
 *     consignee: CustomsPartyInput,
 *     contents_type: ContentsType::*,
 *     items: list<CustomsItemInput>,
 *     shipper: CustomsPartyInput,
 *     incoterm?: Incoterm::*,
 * }
 *
 * @phpstan-type CustomsItemInput array{
 *     description: string,
 *     hs_code: string,
 *     net_weight: float,
 *     origin_country: string,
 *     quantity: int,
 *     unit_value: string,
 *     gtin?: string,
 *     manufacturer_product_id?: string,
 *     merchant_product_id?: string,
 *     parcel_index?: int,
 * }
 *
 * @phpstan-type CustomsPartyInput array{
 *     is_company: bool,
 *     tax_ids?: list<TaxIdInput>,
 * }
 *
 * @phpstan-type Item array{
 *     name: string,
 *     quantity: int,
 *     weight: float,
 *     height?: float,
 *     length?: float,
 *     value?: string,
 *     width?: float,
 * }
 *
 * @phpstan-type OrderAddress array{
 *     country: string,
 *     address?: string,
 *     city?: string,
 *     company?: string,
 *     contact_name?: string,
 *     county?: string,
 *     email?: string,
 *     phone?: string,
 *     postcode?: string,
 * }
 *
 * @phpstan-type Parcel array{
 *     description?: string,
 *     height?: float,
 *     length?: float,
 *     value?: string,
 *     weight?: float,
 *     width?: float,
 * }
 *
 * @phpstan-type QuoteAddress array{
 *     country: string,
 *     address?: string,
 *     city?: string,
 *     company?: string,
 *     contact_name?: string,
 *     county?: string,
 *     email?: string,
 *     phone?: string,
 *     postcode?: string,
 * }
 *
 * @phpstan-type TaxIdInput array{
 *     type: TaxIdType::*,
 *     value: string,
 * }
 */
abstract class Operations
{
    protected function __construct(protected readonly Connection $connection)
    {
    }

    /**
     * List saved addresses.
     *
     * The addresses of My Addresses, the default sender first, then the newest. To send from one, put it in `shipper` of a price or an order.
     *
     * @param int|null $limit Rows per page, at most 100.
     * @param int|null $offset Rows to skip, at most 100000.
     */
    public function listAddresses(?int $limit = null, ?int $offset = null): PagedSavedAddress
    {
        return $this->connection->call(PagedSavedAddress::fromWire(...), 'GET', '/api/v2/addresses', query: compact('limit', 'offset'));
    }

    /**
     * Save an address.
     *
     * Add an address to My Addresses. One you already have is not saved twice: the answer is the saved one.
     *
     * @param string $address Street, house and flat in one line.
     * @param string $city City.
     * @param string $contact_name Person the courier asks for.
     * @param string $country Two-letter country code.
     * @param string $email Email address.
     * @param string $phone Phone number. Without a country code it is read as a number of `country`.
     * @param string $postcode Postcode as written locally.
     * @param string|null $company Company name.
     * @param string|null $county County or region, where the country uses one.
     * @param bool|null $is_default_recipient Mark it as the default recipient. The one before stops being it.
     * @param bool|null $is_default_sender Make it the sender of every order that names none. The one before stops being it.
     */
    public function createAddress(
        string $address,
        string $city,
        string $contact_name,
        string $country,
        string $email,
        string $phone,
        string $postcode,
        ?string $company = null,
        ?string $county = null,
        ?bool $is_default_recipient = null,
        ?bool $is_default_sender = null,
    ): SavedAddress {
        return $this->connection->call(SavedAddress::fromWire(...), 'POST', '/api/v2/addresses', body: Connection::fields(compact('address', 'city', 'contact_name', 'country', 'email', 'phone', 'postcode', 'company', 'county', 'is_default_recipient', 'is_default_sender')));
    }

    /**
     * Find an address.
     *
     * Addresses that match a text, with their coordinates: for a search box above a map of lockers. Data © OpenStreetMap contributors.
     *
     * @param string $query An address or a part of it, as a person types it.
     * @param string|null $country Only addresses in this country: a two-letter code.
     * @param int|null $limit Most addresses to return.
     */
    public function findAddresses(string $query, ?string $country = null, ?int $limit = null): FoundAddresses
    {
        return $this->connection->call(FoundAddresses::fromWire(...), 'GET', '/api/v2/addresses/search', query: compact('query', 'country', 'limit'));
    }

    /**
     * Delete a saved address.
     *
     * Take an address out of My Addresses. Orders you already made keep their addresses.
     *
     * @param string $address_id Address id.
     */
    public function deleteAddress(string $address_id): void
    {
        $this->connection->send('DELETE', Connection::path('/api/v2/addresses/{address_id}', $address_id));
    }

    /**
     * Change a saved address.
     *
     * Send only what changes. Orders you already made keep their addresses.
     *
     * @param string $address_id Address id.
     * @param string|null $address Street, house and flat in one line.
     * @param string|null $city City.
     * @param string|null $company Company name.
     * @param string|null $contact_name Person the courier asks for.
     * @param string|null $country Two-letter country code.
     * @param string|null $county County or region, where the country uses one.
     * @param string|null $email Email address.
     * @param bool|null $is_default_recipient `true` marks it as the default recipient. The one before stops being it.
     * @param bool|null $is_default_sender `true` makes it the sender of every order that names none. The one before stops being it.
     * @param string|null $phone Phone number. Without a country code it is read as a number of `country`.
     * @param string|null $postcode Postcode as written locally.
     */
    public function updateAddress(
        string $address_id,
        ?string $address = null,
        ?string $city = null,
        ?string $company = null,
        ?string $contact_name = null,
        ?string $country = null,
        ?string $county = null,
        ?string $email = null,
        ?bool $is_default_recipient = null,
        ?bool $is_default_sender = null,
        ?string $phone = null,
        ?string $postcode = null,
    ): SavedAddress {
        return $this->connection->call(SavedAddress::fromWire(...), 'PUT', Connection::path('/api/v2/addresses/{address_id}', $address_id), body: Connection::fields(compact('address', 'city', 'company', 'contact_name', 'country', 'county', 'email', 'is_default_recipient', 'is_default_sender', 'phone', 'postcode')));
    }

    /**
     * Get the balance.
     *
     * Your balance and what a payment can use now.
     */
    public function getBalance(): Balance
    {
        return $this->connection->call(Balance::fromWire(...), 'GET', '/api/v2/balance');
    }

    /**
     * List orders.
     *
     * Your orders, newest first, wherever they were made: the API, the website or a shop.
     *
     * @param string|null $search Text in the id, reference, names or cities.
     * @param list<'draft'|'in_queue'|'new'|'in_transit'|'partially_completed'|'completed'|'rejected'|'cancelled'|'refunded'>|null $status Any of these; repeat the parameter.
     * @param bool|null $is_paid `true` for paid orders only, `false` for unpaid ones only.
     * @param OrderSource::*|null $source Only orders made here.
     * @param string|null $created_from Made on this day (UTC) or later.
     * @param string|null $created_to Made on this day (UTC) or earlier.
     * @param int|null $limit Rows per page, at most 100.
     * @param int|null $offset Rows to skip, at most 100000.
     */
    public function listOrders(
        ?string $search = null,
        ?array $status = null,
        ?bool $is_paid = null,
        ?string $source = null,
        ?string $created_from = null,
        ?string $created_to = null,
        ?int $limit = null,
        ?int $offset = null,
    ): PagedOrderSummary {
        return $this->connection->call(PagedOrderSummary::fromWire(...), 'GET', '/api/v2/orders', query: compact('search', 'status', 'is_paid', 'source', 'created_from', 'created_to', 'limit', 'offset'));
    }

    /**
     * Create an order.
     *
     * Send who sends, who receives and one entry for every parcel. With `pay: true` the answer is the paid order with its `label`.
     *
     * - **Without `pay`** the order is saved unpaid, with the status `draft`, and nothing is charged. Its answer has no `label` and no `tracking_url`.
     *   An order nobody pays is deleted after 14 days.
     * - **Recipient not known yet:** without `pay` a `consignee` with only its `country` is enough. Send the rest with `PUT /orders/{order}`; the price can
     *   change with the postcode. Until the recipient is complete paying is a 409, and `errors` names every missing field.
     * - **Left out:** `shipper` comes from your default sender in My Addresses, and `parcels`, or part of a parcel, from your default package in
     *   My Packages. Without that default the order is refused, nothing is saved or charged, and the error names every missing field.
     * - **No double orders:** the same `reference` again returns the first order and charges nothing, while that order is unpaid or waits for the courier.
     *   Its label comes along when it is ready. With another recipient, address, parcel or service the same `reference` is a 409. Once the first order
     *   is on its way, cancelled or refunded, the `reference` can start a new order. Without a `reference` every call is a new order.
     * - **Lockers:** send a `transportation_type` with a locker and the nearest points are taken. To let your customer pick, save the order
     *   without `pay`, show the points of `GET /service-points` and pay with the chosen ones. With no point nearby the order is saved without one,
     *   and it cannot be paid until it has a point or a door service.
     * - **Balance and card are not enough:** a 402. Nothing is saved or charged.
     * - **202:** the payment is not confirmed yet and the order is kept. Do not pay again, read the order.
     * - **The answer is short.** Everything else about the order is in `GET /orders/{order}`.
     *
     * @param OrderAddress $consignee Who receives. Without `pay` the country is enough and the rest can come later.
     * @param list<AddOn::*>|null $add_ons Extras to buy with the order.
     * @param string|null $collection_date Pickup day. Empty means the first possible one.
     * @param CustomsInput|null $customs Declaration for a route out of the EU. Needed before the order is paid.
     * @param string|null $expected_total The total you showed your customer, in EUR. If the price is no longer this, nothing is charged.
     * @param LabelFormat::*|null $label_format File type of `label`.
     * @param LabelSize::*|null $label_size Paper size of `label`. Empty means your account's setting.
     * @param PackageType::*|null $package_type Parcels or pallets.
     * @param list<Parcel>|null $parcels One entry for every parcel or pallet, at most 20. Needed unless you have a default package in My Packages.
     * @param bool|null $pay Pay now: from your balance, and from your saved card what the balance does not cover. Without it the order is saved unpaid and nothing is charged.
     * @param string|null $reference Your own number for the order. It works wherever the order id does, and stops double orders.
     * @param OrderAddress|null $shipper Who sends. Needed unless you have a default sender in My Addresses.
     * @param TransportationType::*|null $transportation_type How the parcel travels.
     * @param ServiceVariant::*|null $variant `economy` is the cheapest.
     * @param bool|null $wait_for_label Wait up to 60 seconds for the label. Send false to get the answer at once and the label later.
     * @param string|null $idempotencyKey Your own key, to repeat this call safely after a restart.
     * @param string|null $currency Currency of this call: of every `value` of `parcels` and `unit_value` of `customs`. We turn them into EUR at our daily rate. Empty means EUR. Prices, `expected_total` and every charge stay in EUR.
     */
    public function createOrder(
        array $consignee,
        ?array $add_ons = null,
        ?string $collection_date = null,
        ?array $customs = null,
        ?string $expected_total = null,
        ?string $label_format = null,
        ?string $label_size = null,
        ?string $package_type = null,
        ?array $parcels = null,
        ?bool $pay = null,
        ?string $reference = null,
        ?array $shipper = null,
        ?string $transportation_type = null,
        ?string $variant = null,
        ?bool $wait_for_label = null,
        ?string $idempotencyKey = null,
        ?string $currency = null,
    ): OrderReceipt {
        return $this->connection->call(OrderReceipt::fromWire(...), 'POST', '/api/v2/orders', body: Connection::fields(compact('consignee', 'add_ons', 'collection_date', 'currency', 'customs', 'expected_total', 'label_format', 'label_size', 'package_type', 'parcels', 'pay', 'reference', 'shipper', 'transportation_type', 'variant', 'wait_for_label')), idempotencyKey: $idempotencyKey ?? Connection::newIdempotencyKey());
    }

    /**
     * Get an order.
     *
     * The full order. `cancel` says what cancelling costs now.
     *
     * @param string $order The order's id or your own `reference`.
     */
    public function getOrder(string $order): Order
    {
        return $this->connection->call(Order::fromWire(...), 'GET', Connection::path('/api/v2/orders/{order}', $order));
    }

    /**
     * Change an unpaid order.
     *
     * Send only what changes. The answer is the order with its new price. A paid order cannot be changed.
     *
     * When the address or the parcels leave an order without a service, its next change needs a `transportation_type`.
     *
     * @param string $order The order's id or your own `reference`.
     * @param list<AddOn::*>|null $add_ons Replaces the extras; an empty list removes them.
     * @param string|null $collection_date Pickup day.
     * @param OrderAddress|null $consignee Replaces the whole address.
     * @param string|null $consignee_point Where the parcel is collected: an `id` from `GET /service-points`.
     * @param CustomsInput|null $customs Replaces the whole declaration.
     * @param list<Parcel>|null $parcels Replaces every parcel.
     * @param string|null $reference Your own number for the order.
     * @param OrderAddress|null $shipper Replaces the whole address.
     * @param string|null $shipper_point Where the parcel is dropped off: an `id` from `GET /service-points`.
     * @param TransportationType::*|null $transportation_type How the parcel travels.
     * @param ServiceVariant::*|null $variant `economy` is the cheapest.
     * @param string|null $currency Currency of this call: of every `value` of `parcels` and `unit_value` of `customs`. We turn them into EUR at our daily rate. Empty means EUR. Prices, `expected_total` and every charge stay in EUR.
     * @param PackageType::*|null $package_type Parcels or pallets. Send `parcels` to match.
     */
    public function updateOrder(
        string $order,
        ?array $add_ons = null,
        ?string $collection_date = null,
        ?array $consignee = null,
        ?string $consignee_point = null,
        ?array $customs = null,
        ?array $parcels = null,
        ?string $reference = null,
        ?array $shipper = null,
        ?string $shipper_point = null,
        ?string $transportation_type = null,
        ?string $variant = null,
        ?string $currency = null,
        ?string $package_type = null,
    ): Order {
        return $this->connection->call(Order::fromWire(...), 'PUT', Connection::path('/api/v2/orders/{order}', $order), body: Connection::fields(compact('add_ons', 'collection_date', 'consignee', 'consignee_point', 'currency', 'customs', 'package_type', 'parcels', 'reference', 'shipper', 'shipper_point', 'transportation_type', 'variant')));
    }

    /**
     * Cancel an order.
     *
     * A paid order is cancelled and refunded in the same call, less the fee. `cancel` of the order shows the fee and the refund before you call.
     *
     * - **An unpaid order** is deleted.
     * - **`waiting_for_courier`:** the courier has not confirmed yet, so nothing is refunded yet. Send the same call later to get the refund.
     * - **An order the courier cancelled** is refunded with this call.
     *
     * @param string $order The order's id or your own `reference`.
     * @param string|null $expected_fee The fee you agreed to, in EUR. If it is another one now, nothing is cancelled.
     * @param RefundTo::*|null $refund_to Where the money goes.
     * @param string|null $idempotencyKey Your own key, to repeat this call safely after a restart.
     */
    public function cancelOrder(
        string $order,
        ?string $expected_fee = null,
        ?string $refund_to = null,
        ?string $idempotencyKey = null,
    ): Cancellation {
        return $this->connection->call(Cancellation::fromWire(...), 'POST', Connection::path('/api/v2/orders/{order}/cancel', $order), body: Connection::fields(compact('expected_fee', 'refund_to')), idempotencyKey: $idempotencyKey ?? Connection::newIdempotencyKey());
    }

    /**
     * Download the label.
     *
     * The label of every parcel of the order in one file. Name more orders in `orders` to print them together.
     *
     * @param string $order The order's id or your own `reference`.
     * @param 'pdf'|'zpl'|'qr'|null $format `zpl` is for label printers, `qr` for drop-off without a printer.
     * @param LabelSize::*|null $size Paper size. Empty means your account's setting.
     * @param list<string>|null $orders More orders for the same file; repeat the parameter.
     * @param 'label'|'customs_invoice'|null $document `customs_invoice` is the paper that travels with a parcel across the EU border.
     */
    public function getLabel(
        string $order,
        ?string $format = null,
        ?string $size = null,
        ?array $orders = null,
        ?string $document = null,
    ): string {
        return $this->connection->send('GET', Connection::path('/api/v2/orders/{order}/label', $order), query: compact('format', 'size', 'orders', 'document'))->body;
    }

    /**
     * Pay an unpaid order.
     *
     * Pay from your balance, and from your saved card what the balance does not cover. The answer is the paid order with its `label`.
     *
     * - **Lockers:** send the points your customer chose as `shipper_point` and `consignee_point`. An order that needs a point and has none is a 409.
     * - **An incomplete order** is a 409, and `errors` names every missing or wrong field.
     * - **A refused payment** is a 402: nothing is charged, and the order stays unpaid with the chosen points.
     * - **202:** the payment is not confirmed yet. Do not pay again, read the order.
     *
     * @param string $order The order's id or your own `reference`.
     * @param string|null $consignee_point Where the parcel is collected: an `id` from `GET /service-points`.
     * @param string|null $expected_total The total you showed your customer, in EUR. If the price is no longer this, nothing is charged.
     * @param LabelFormat::*|null $label_format File type of `label`.
     * @param LabelSize::*|null $label_size Paper size of `label`. Empty means your account's setting.
     * @param string|null $shipper_point Where the parcel is dropped off: an `id` from `GET /service-points`.
     * @param bool|null $wait_for_label Wait up to 60 seconds for the label. Send false to get the answer at once and the label later.
     * @param string|null $idempotencyKey Your own key, to repeat this call safely after a restart.
     */
    public function payOrder(
        string $order,
        ?string $consignee_point = null,
        ?string $expected_total = null,
        ?string $label_format = null,
        ?string $label_size = null,
        ?string $shipper_point = null,
        ?bool $wait_for_label = null,
        ?string $idempotencyKey = null,
    ): OrderReceipt {
        return $this->connection->call(OrderReceipt::fromWire(...), 'POST', Connection::path('/api/v2/orders/{order}/pay', $order), body: Connection::fields(compact('consignee_point', 'expected_total', 'label_format', 'label_size', 'shipper_point', 'wait_for_label')), idempotencyKey: $idempotencyKey ?? Connection::newIdempotencyKey());
    }

    /**
     * List packages.
     *
     * The packages of My Packages. `POST /packages/estimate` packs your products into them.
     */
    public function listPackages(): PackageList
    {
        return $this->connection->call(PackageList::fromWire(...), 'GET', '/api/v2/packages');
    }

    /**
     * Save a package.
     *
     * Add a package to My Packages.
     *
     * @param float $height Height in centimetres.
     * @param float $length Length in centimetres.
     * @param string $name Its name.
     * @param float $weight Weight in kilograms, used when a call names none. At least 1.
     * @param float $width Width in centimetres.
     * @param bool|null $is_default Make it the default package. The one before stops being it.
     * @param int|null $packing_share Percent of the volume kept for packing material, 0 to 50. Empty means 10.
     * @param string|null $value Value in EUR, used when a call names none. Empty means 1.00.
     */
    public function createPackage(
        float $height,
        float $length,
        string $name,
        float $weight,
        float $width,
        ?bool $is_default = null,
        ?int $packing_share = null,
        ?string $value = null,
    ): Package {
        return $this->connection->call(Package::fromWire(...), 'POST', '/api/v2/packages', body: Connection::fields(compact('height', 'length', 'name', 'weight', 'width', 'is_default', 'packing_share', 'value')));
    }

    /**
     * Estimate the parcels.
     *
     * Which parcels your products travel in: send the products, and use the answer as `parcels` of a price or an order, with the same `currency`.
     * Nothing is saved.
     *
     * - **The package:** the smallest one of My Packages that holds all products by volume, less its `packing_share`, and is as long as the longest one.
     * - **More than one parcel:** when no package holds them all, the largest is filled first. A parcel weighs at most 30 kg, unless one product alone is
     *   heavier. A product that fits no package is a parcel of its own size.
     * - **No packages in My Packages:** the products are stacked, and each parcel has the size of its stack, up to 30 kg.
     * - **A product without all three sizes:** all products are one parcel in your default package. Without a default package that is a 422.
     *
     * @param list<Item> $items Every product of the shipment.
     * @param string|null $currency Currency of every `value` in this call and in its answer. Nothing is converted. Empty means EUR.
     */
    public function estimateParcels(array $items, ?string $currency = null): EstimatedParcels
    {
        return $this->connection->call(EstimatedParcels::fromWire(...), 'POST', '/api/v2/packages/estimate', body: Connection::fields(compact('items', 'currency')), readOnly: true);
    }

    /**
     * Delete a package.
     *
     * Take a package out of My Packages. Orders you already made keep their parcels.
     *
     * @param string $package_id Package id.
     */
    public function deletePackage(string $package_id): void
    {
        $this->connection->send('DELETE', Connection::path('/api/v2/packages/{package_id}', $package_id));
    }

    /**
     * Change a package.
     *
     * Send only what changes. Orders you already made keep their parcels.
     *
     * @param string $package_id Package id.
     * @param float|null $height Height in centimetres.
     * @param bool|null $is_default `true` makes it the default package. The one before stops being it.
     * @param float|null $length Length in centimetres.
     * @param string|null $name Its name.
     * @param int|null $packing_share Percent of the volume kept for packing material, 0 to 50.
     * @param string|null $value Value in EUR, used when a call names none.
     * @param float|null $weight Weight in kilograms, used when a call names none. At least 1.
     * @param float|null $width Width in centimetres.
     */
    public function updatePackage(
        string $package_id,
        ?float $height = null,
        ?bool $is_default = null,
        ?float $length = null,
        ?string $name = null,
        ?int $packing_share = null,
        ?string $value = null,
        ?float $weight = null,
        ?float $width = null,
    ): Package {
        return $this->connection->call(Package::fromWire(...), 'PUT', Connection::path('/api/v2/packages/{package_id}', $package_id), body: Connection::fields(compact('height', 'is_default', 'length', 'name', 'packing_share', 'value', 'weight', 'width')));
    }

    /**
     * Get a price.
     *
     * What a shipment costs with each service that can take it, cheapest first. No order is made.
     *
     * A country and a postcode are enough as an address. Works without a key too, at the price for a private customer: then send `shipper` and
     * `parcels`, because a visitor has no defaults.
     *
     * @param QuoteAddress $consignee Where the parcel goes.
     * @param string|null $collection_date Pickup day. Empty means the first possible one.
     * @param PackageType::*|null $package_type Parcels or pallets.
     * @param list<Parcel>|null $parcels One entry for every parcel or pallet, at most 20. Needed unless you have a default package in My Packages.
     * @param QuoteAddress|null $shipper Where it is sent from. Needed unless you have a default sender in My Addresses.
     * @param TransportationType::*|null $transportation_type Only this service. Empty returns all of them.
     * @param string|null $currency Currency of this call, at our daily rate: every `value` you send is in it, and so are the prices of the answer. Empty means EUR. `expected_total` of an order and every charge are in EUR.
     */
    public function getQuote(
        array $consignee,
        ?string $collection_date = null,
        ?string $package_type = null,
        ?array $parcels = null,
        ?array $shipper = null,
        ?string $transportation_type = null,
        ?string $currency = null,
    ): Quote {
        return $this->connection->call(Quote::fromWire(...), 'POST', '/api/v2/quotes', body: Connection::fields(compact('consignee', 'collection_date', 'currency', 'package_type', 'parcels', 'shipper', 'transportation_type')), readOnly: true);
    }

    /**
     * Find lockers for an order.
     *
     * The lockers and parcel shops this order can use, within 10 km of each address, nearest first. Send the chosen `id`s when you pay.
     *
     * With `latitude` and `longitude` both sides are searched around that spot, for example one from `GET /addresses/search`.
     *
     * @param string $order The order's id or your own `reference`.
     * @param float|null $latitude Look around this spot, not around the address. Send it with `longitude`.
     * @param float|null $longitude Look around this spot, not around the address. Send it with `latitude`.
     * @param int|null $limit Most points for each side.
     */
    public function listServicePoints(
        string $order,
        ?float $latitude = null,
        ?float $longitude = null,
        ?int $limit = null,
    ): ServicePoints {
        return $this->connection->call(ServicePoints::fromWire(...), 'GET', '/api/v2/service-points', query: compact('order', 'latitude', 'longitude', 'limit'));
    }

    /**
     * Track a parcel.
     *
     * Where a shipment is, parcel by parcel. Your own order needs only its code. For any other shipment, or without a key, add the `postcode` of either address.
     *
     * @param string $code Order id, parcel id or your own `reference`.
     * @param string|null $postcode Postcode of either address. Only for a shipment that is not yours.
     */
    public function getTracking(string $code, ?string $postcode = null): Tracking
    {
        return $this->connection->call(Tracking::fromWire(...), 'GET', Connection::path('/api/v2/tracking/{code}', $code), query: compact('postcode'));
    }

    /**
     * Delete a webhook.
     *
     * Stop sending events to an address.
     *
     * @param string $url The address to stop sending to.
     */
    public function deleteWebhook(string $url): void
    {
        $this->connection->send('DELETE', '/api/v2/webhooks', query: compact('url'));
    }

    /**
     * List webhooks.
     *
     * Every address that receives events, newest first.
     */
    public function listWebhooks(): WebhookList
    {
        return $this->connection->call(WebhookList::fromWire(...), 'GET', '/api/v2/webhooks');
    }

    /**
     * Create a webhook.
     *
     * We POST an event to your address when something happens to an order. The answer holds the signing secret, shown only this once.
     *
     * - **Answer with a 2xx within 10 seconds.** Anything else is tried again, up to five more times.
     * - **Check the signature** before you trust an event. It follows [Standard Webhooks](https://www.standardwebhooks.com/), with the headers
     *   `webhook-id`, `webhook-timestamp` and `webhook-signature`. Every SDK checks it in one call.
     * - **The same event can arrive twice.** Its `webhook-id` is the same both times.
     * - **To change the events** of an address, delete its webhook and create it again.
     *
     * @param list<WebhookEventType::*> $events Events to receive.
     * @param string $url Public HTTPS address of your server.
     */
    public function createWebhook(array $events, string $url): WebhookWithSecret
    {
        return $this->connection->call(WebhookWithSecret::fromWire(...), 'POST', '/api/v2/webhooks', body: Connection::fields(compact('events', 'url')));
    }
}
