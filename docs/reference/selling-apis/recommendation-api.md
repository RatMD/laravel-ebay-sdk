---
outline: deep
---
# Recommendation API

<Badge type="warning" style="margin-left:0.75rem;">v1.1.0</Badge> <DocsBadge path="sell/recommendation/static/overview.html" />

The Recommendation API returns information that sellers can use to configure Promoted Listings ad
campaigns.

> [!NOTE]
> The Recommendation API only applies to general strategy campaigns that use the Cost Per Sale (CPS)
> funding model; it does not apply to priority strategy campaigns that use the Cost Per Click (CPC)
> funding model.

The Recommendation API currently has a single recommendation type, AD, that returns information
pertaining to Promoted Listings ad campaigns. Seller can use the recommendations returned as
guidelines for setting up campaigns.

In the eBay marketplace, where an increased visibility directly correlates to the buyer conversion
rate, information returned with the AD recommendation type can help you know which listings to
promote and how to configure ad campaigns.

## ListingRecommendation

### FindListingRecommendations <DocsBadge path="https://developer.ebay.com/api-docs/sell/recommendation/resources/listing_recommendation/methods/findListingRecommendations" />

<ResourcePath method="POST">/sell/recommendation/v1/find</ResourcePath>

User token · `api.ebay.com`

The find method currently returns information for a single recommendation type (AD) which contains
information that sellers can use to configure [Promoted Listings](https://developer.ebay.com/api-docs/sell/static/marketing/promoted-listings.html)
ad campaigns.

The response from this method includes an array of the seller's listing IDs, where each element in
the array contains recommendations related to the associated listing ID. For details on how to use
this method, [see Using the Recommendation API to help configure campaigns](https://developer.ebay.com/api-docs/sell/static/marketing/pl-reco-api.html).

```php
use Rat\eBaySDK\API\RecommendationAPI\ListingRecommendation\FindListingRecommendations;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new FindListingRecommendations(
    marketplaceId: $marketplaceId, // string
    filter: $filter, // null|string|FilterQuery = null
    limit: $limit, // int = 10
    offset: $offset, // int = 0
    payload: $payload, // ?array = null
);
$response = $client->execute($request);
```
