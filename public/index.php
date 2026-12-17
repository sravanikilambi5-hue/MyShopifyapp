<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Shopify\Context;
use Shopify\Auth\OAuth;
use Shopify\Auth\FileSessionStorage;
use Shopify\Clients\Graphql;
use Shopify\Webhooks\Registry;

Context::initialize(
    'YOUR_API_KEY',
    'YOUR_API_SECRET',
    ['write_products']",
    Context::$API_VERSION,
    new FileSessionStorage('/tmp/shopify_sessions')
);
