---
outline: deep
---

# Logistics API

<DocsBadge path="https://developer.ebay.com/develop/api/spec/logistics_api.json" />

Request a shipping quote, choose a rate and create a shipment. Use the resulting shipment ID to download its label. Availability depends on the seller and marketplace.

## Shipment

### CancelShipment <DocsBadge path="https://developer.ebay.com/develop/api/sell/logistics_api/shipment/cancelShipment" />

<ResourcePath method="POST">/sell/logistics/v1_beta/shipment/{shipmentId}/cancel</ResourcePath>

User token · `api.ebay.com`

Cancel a shipment by ID.

```php
use Rat\eBaySDK\API\LogisticsAPI\Shipment\CancelShipment;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new CancelShipment(
    shipmentId: $shipmentId, // string
);
$response = $client->execute($request);
```

### CreateFromShippingQuote <DocsBadge path="https://developer.ebay.com/develop/api/sell/logistics_api/shipment/createFromShippingQuote" />

<ResourcePath method="POST">/sell/logistics/v1_beta/shipment/create_from_shipping_quote</ResourcePath>

User token · `api.ebay.com`

Create a shipment using the selected rate from a shipping quote.

```php
use Rat\eBaySDK\API\LogisticsAPI\Shipment\CreateFromShippingQuote;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new CreateFromShippingQuote(
    marketplaceId: $marketplaceId, // string
    payload: $payload, // array
);
$response = $client->execute($request);
```

### DownloadLabelFile <DocsBadge path="https://developer.ebay.com/develop/api/sell/logistics_api/shipment/downloadLabelFile" />

<ResourcePath method="GET">/sell/logistics/v1_beta/shipment/{shipmentId}/download_label_file</ResourcePath>

User token · `api.ebay.com`

Download a label as PDF by default. Write the response body as binary data.

```php
use Rat\eBaySDK\API\LogisticsAPI\Shipment\DownloadLabelFile;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new DownloadLabelFile(
    shipmentId: $shipmentId, // string
    accept: $accept, // string = 'application/pdf'
);
$response = $client->execute($request);
```

### GetShipment <DocsBadge path="https://developer.ebay.com/develop/api/sell/logistics_api/shipment/getShipment" />

<ResourcePath method="GET">/sell/logistics/v1_beta/shipment/{shipmentId}</ResourcePath>

User token · `api.ebay.com`

Retrieve shipment details and status.

```php
use Rat\eBaySDK\API\LogisticsAPI\Shipment\GetShipment;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetShipment(
    shipmentId: $shipmentId, // string
);
$response = $client->execute($request);
```

## ShippingQuote

### CreateShippingQuote <DocsBadge path="https://developer.ebay.com/develop/api/sell/logistics_api/shipping_quote/createShippingQuote" />

<ResourcePath method="POST">/sell/logistics/v1_beta/shipping_quote</ResourcePath>

User token · `api.ebay.com`

Request shipping rates for a package and destination.

```php
use Rat\eBaySDK\API\LogisticsAPI\ShippingQuote\CreateShippingQuote;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new CreateShippingQuote(
    marketplaceId: $marketplaceId, // string
    payload: $payload, // array
);
$response = $client->execute($request);
```

### GetShippingQuote <DocsBadge path="https://developer.ebay.com/develop/api/sell/logistics_api/shipping_quote/getShippingQuote" />

<ResourcePath method="GET">/sell/logistics/v1_beta/shipping_quote/{shippingQuoteId}</ResourcePath>

User token · `api.ebay.com`

Retrieve an existing quote and its available rates.

```php
use Rat\eBaySDK\API\LogisticsAPI\ShippingQuote\GetShippingQuote;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetShippingQuote(
    shippingQuoteId: $shippingQuoteId, // string
);
$response = $client->execute($request);
```
