<?php

declare(strict_types=1);

namespace Ecoparcel\Sdk\Api;

/** Where an order was made. */
final class OrderSource
{
    public const WEB = 'web';
    public const API = 'api';
    public const WOOCOMMERCE = 'woocommerce';
    public const PRESTASHOP = 'prestashop';
    public const SHOPIFY = 'shopify';
    public const ETSY = 'etsy';
    public const BIGCOMMERCE = 'bigcommerce';
    public const ODOO = 'odoo';
    public const EBAY = 'ebay';
    public const MAGENTO = 'magento';
    public const OPENCART = 'opencart';
    public const WIX = 'wix';
}
