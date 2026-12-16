---
outline: deep
---

# Charity API

<DocsBadge path="https://developer.ebay.com/develop/api/spec/charity_api.json" />

Find charities supported by an eBay marketplace. Supply the marketplace ID with each request.

## CharityOrg

### GetCharityOrg <DocsBadge path="https://developer.ebay.com/develop/api/commerce/charity_api/charity_org/getCharityOrg" />

<ResourcePath method="GET">/commerce/charity/v1/charity_org/{charityOrgId}</ResourcePath>

Application token · `api.ebay.com`

Look up a charity by its eBay organization ID and marketplace.

```php
use Rat\eBaySDK\API\CharityAPI\CharityOrg\GetCharityOrg;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetCharityOrg(
    charityOrgId: $charityOrgId, // string
    marketplaceId: $marketplaceId, // string
);
$response = $client->execute($request);
```

### GetCharityOrgs <DocsBadge path="https://developer.ebay.com/develop/api/commerce/charity_api/charity_org/getCharityOrgs" />

<ResourcePath method="GET">/commerce/charity/v1/charity_org</ResourcePath>

Application token · `api.ebay.com`

Search by text or registration IDs. Use limit and offset to page through matches.

```php
use Rat\eBaySDK\API\CharityAPI\CharityOrg\GetCharityOrgs;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetCharityOrgs(
    marketplaceId: $marketplaceId, // string
    limit: $limit, // ?int = null
    offset: $offset, // ?int = null
    q: $q, // ?string = null
    registrationIds: $registrationIds, // ?string = null
);
$response = $client->execute($request);
```
