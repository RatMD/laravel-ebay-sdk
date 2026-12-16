---
outline: deep
---
# Traditional / Order Management

<DocsBadge path="https://developer.ebay.com/devzone/xml/docs/Reference/eBay/OrderManagementIndex.html" />

This Call Reference describes the elements and attributes for each Order Management call below.

## AddOrder <DocsBadge path="https://developer.ebay.com/devzone/xml/docs/Reference/eBay/AddOrder.html" />

> [!WARNING]
> Deprecated. Scheduled to close on 2027-06-30. [Migration options](/reference/deprecations)

<ResourcePath method="POST">/ws/api.dll</ResourcePath>

Trading OAuth · `api.ebay.com`

Combines two or more order line items into a single order, enabling a buyer to pay for all of those
order line items with a single payment.

```php
use Rat\eBaySDK\API\TraditionalAPI\Order\AddOrder;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new AddOrder(
    payload: $payload, // null|array|string = null
);
$response = $client->execute($request);
```

## CompleteSale <DocsBadge path="https://developer.ebay.com/devzone/xml/docs/Reference/eBay/CompleteSale.html" />

> [!WARNING]
> Deprecated. Scheduled to close on 2027-06-30. [Migration options](/reference/deprecations)

<ResourcePath method="POST">/ws/api.dll</ResourcePath>

Trading OAuth · `api.ebay.com`

Enables a seller to do various tasks after the creation of an order.

```php
use Rat\eBaySDK\API\TraditionalAPI\Order\CompleteSale;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new CompleteSale(
    payload: $payload, // null|array|string = null
);
$response = $client->execute($request);
```

## GetItemTransactions <DocsBadge path="https://developer.ebay.com/devzone/xml/docs/Reference/eBay/GetItemTransactions.html" />

> [!WARNING]
> Deprecated. Scheduled to close on 2027-06-30. [Migration options](/reference/deprecations)

<ResourcePath method="POST">/ws/api.dll</ResourcePath>

Trading OAuth · `api.ebay.com`

Retrieves order line item information for a specified ItemID.

```php
use Rat\eBaySDK\API\TraditionalAPI\Order\GetItemTransactions;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetItemTransactions(
    payload: $payload, // null|array|string = null
);
$response = $client->execute($request);
```

## GetOrders <DocsBadge path="https://developer.ebay.com/devzone/xml/docs/Reference/eBay/GetOrders.html" />

> [!WARNING]
> Deprecated. Scheduled to close on 2027-06-30. [Migration options](/reference/deprecations)

<ResourcePath method="POST">/ws/api.dll</ResourcePath>

Trading OAuth · `api.ebay.com`

Retrieves the orders for which the authenticated user is a participant, either as the buyer or the seller.

```php
use Rat\eBaySDK\API\TraditionalAPI\Order\GetOrders;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetOrders(
    payload: $payload, // null|array|string = null
);
$response = $client->execute($request);
```

## GetSellerTransactions <DocsBadge path="https://developer.ebay.com/devzone/xml/docs/Reference/eBay/GetSellerTransactions.html" />

<ResourcePath method="POST">/ws/api.dll</ResourcePath>

Trading OAuth · `api.ebay.com`

Retrieves order line item information for the user for which the call is made, and not for any other user.

```php
use Rat\eBaySDK\API\TraditionalAPI\Order\GetSellerTransactions;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetSellerTransactions(
    payload: $payload, // null|array|string = null
);
$response = $client->execute($request);
```

## SendInvoice <DocsBadge path="https://developer.ebay.com/devzone/xml/docs/Reference/eBay/SendInvoice.html" />

> [!WARNING]
> Deprecated. Scheduled to close on 2027-06-30. [Migration options](/reference/deprecations)

<ResourcePath method="POST">/ws/api.dll</ResourcePath>

Trading OAuth · `api.ebay.com`

Enables a seller to send an order invoice to a buyer.

```php
use Rat\eBaySDK\API\TraditionalAPI\Order\SendInvoice;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new SendInvoice(
    payload: $payload, // null|array|string = null
);
$response = $client->execute($request);
```
