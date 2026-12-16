---
outline: deep
---
# Traditional / eBay Metadata

<DocsBadge path="https://developer.ebay.com/devzone/xml/docs/Reference/eBay/MetadataIndex.html" />

This Call Reference describes the elements and attributes for each eBay Metadata call below.

## GetAllBidders <DocsBadge path="https://developer.ebay.com/devzone/xml/docs/Reference/eBay/GetAllBidders.html" />

<ResourcePath method="POST">/ws/api.dll</ResourcePath>

Trading OAuth · `api.ebay.com`

Provides three modes for retrieving a list of the users that bid on a listing.

```php
use Rat\eBaySDK\API\TraditionalAPI\Metadata\GetAllBidders;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetAllBidders(
    payload: $payload, // null|array|string = null
);
$response = $client->execute($request);
```

## GetCategories <DocsBadge path="https://developer.ebay.com/devzone/xml/docs/Reference/eBay/GetCategories.html" />

> [!CAUTION]
> Retired on 2026-04-15. Construction throws `DecommissionedException`. [Migration options](/reference/deprecations)

<ResourcePath method="POST">/ws/api.dll</ResourcePath>

Trading OAuth · `api.ebay.com`

Retrieves the latest eBay category hierarchy for a given eBay site. Information returned for each
category includes the category name and the unique ID for the category (unique within the eBay site
for which categories are retrieved). A category ID is a required input when you list most items.

Former request class: `Rat\eBaySDK\API\TraditionalAPI\Metadata\GetCategories`.

## GetCategoryFeatures <DocsBadge path="https://developer.ebay.com/devzone/xml/docs/Reference/eBay/GetCategoryFeatures.html" />

> [!CAUTION]
> Retired on 2026-06-04. Construction throws `DecommissionedException`. [Migration options](/reference/deprecations)

<ResourcePath method="POST">/ws/api.dll</ResourcePath>

Trading OAuth · `api.ebay.com`

Returns information about the features that are applicable to different categories, such as listing
durations, shipping term requirements, and Best Offer support.

Former request class: `Rat\eBaySDK\API\TraditionalAPI\Metadata\GetCategoryFeatures`.

## GetDescriptionTemplates <DocsBadge path="https://developer.ebay.com/devzone/xml/docs/Reference/eBay/GetDescriptionTemplates.html" />

<ResourcePath method="POST">/ws/api.dll</ResourcePath>

Trading OAuth · `api.ebay.com`

Retrieves Theme and Layout specifications for the display of an item's description.

```php
use Rat\eBaySDK\API\TraditionalAPI\Metadata\GetDescriptionTemplates;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetDescriptionTemplates(
    payload: $payload, // null|array|string = null
);
$response = $client->execute($request);
```

## GeteBayDetails <DocsBadge path="https://developer.ebay.com/devzone/xml/docs/Reference/eBay/GeteBayDetails.html" />

> [!WARNING]
> Deprecated. Scheduled to close on 2027-06-30. [Migration options](/reference/deprecations)

<ResourcePath method="POST">/ws/api.dll</ResourcePath>

Trading OAuth · `api.ebay.com`

Retrieves eBay IDs and codes (e.g., site IDs and shipping service codes), enumerated data (e.g.,
payment methods), and other common eBay meta-data.

```php
use Rat\eBaySDK\API\TraditionalAPI\Metadata\GeteBayDetails;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GeteBayDetails(
    payload: $payload, // null|array|string = null
);
$response = $client->execute($request);
```

## GetItemShipping <DocsBadge path="https://developer.ebay.com/devzone/xml/docs/Reference/eBay/GetItemShipping.html" />

<ResourcePath method="POST">/ws/api.dll</ResourcePath>

Trading OAuth · `api.ebay.com`

Returns shipping cost estimates for an item for every calculated shipping service that the seller
has offered with the listing.

```php
use Rat\eBaySDK\API\TraditionalAPI\Metadata\GetItemShipping;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetItemShipping(
    payload: $payload, // null|array|string = null
);
$response = $client->execute($request);
```
