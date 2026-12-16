---
outline: deep
---
# Traditional / eBay Stores

<DocsBadge path="https://developer.ebay.com/devzone/xml/docs/Reference/eBay/eBayStoresIndex.html" />

This Call Reference describes the elements and attributes for each eBay Stores call below.

## GetStore <DocsBadge path="https://developer.ebay.com/devzone/xml/docs/Reference/eBay/GetStore.html" />

<ResourcePath method="POST">/ws/api.dll</ResourcePath>

Trading OAuth · `api.ebay.com`

Retrieves configuration information for the eBay store owned by the specified UserID, or by the
caller.

```php
use Rat\eBaySDK\API\TraditionalAPI\Stores\GetStore;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetStore(
    payload: $payload, // null|array|string = null
);
$response = $client->execute($request);
```

## GetStoreCategoryUpdateStatus <DocsBadge path="https://developer.ebay.com/devzone/xml/docs/Reference/eBay/GetStoreCategoryUpdateStatus.html" />

<ResourcePath method="POST">/ws/api.dll</ResourcePath>

Trading OAuth · `api.ebay.com`

Returns the status of the processing for category-structure changes specified with a call to
SetStoreCategories.

```php
use Rat\eBaySDK\API\TraditionalAPI\Stores\GetStoreCategoryUpdateStatus;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetStoreCategoryUpdateStatus(
    payload: $payload, // null|array|string = null
);
$response = $client->execute($request);
```

## SetStoreCategories <DocsBadge path="https://developer.ebay.com/devzone/xml/docs/Reference/eBay/SetStoreCategories.html" />

<ResourcePath method="POST">/ws/api.dll</ResourcePath>

Trading OAuth · `api.ebay.com`

Changes the category structure of an eBay store.

```php
use Rat\eBaySDK\API\TraditionalAPI\Stores\SetStoreCategories;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new SetStoreCategories(
    payload: $payload, // null|array|string = null
);
$response = $client->execute($request);
```
