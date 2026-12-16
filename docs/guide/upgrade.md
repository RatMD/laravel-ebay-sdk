# Upgrading to 0.3.0 (Beta)

Start with [retired and scheduled operations](/reference/deprecations). Then check your imports,
named arguments and token configuration. The [SDK changelog](/changelog/changes) lists each change.

## Update imports

The names below are relative to `Rat\eBaySDK\API`. Update queued job payloads and serialized class
references before deploying a new worker version.

| Previous name or location | Use in 0.3.0 |
| --- | --- |
| `FeedAPI\Schedule\GetLastResultFile` | `FeedAPI\Schedule\GetLatestResultFile` |
| `LeadsAPI\ClassifiedLead\GetAllClassifiedLeadsByItemId` | `LeadsAPI\ClassifiedLead\GetClassifiedLeadsByItemId` |
| `AccountAPIv2\RateTable\GetRateTables` | `AccountAPIv2\RateTable\GetRateTable` for a single ID. Account v1 still has `GetRateTables`. |
| `AccountAPI\PaymentsProgram\Onboarding\GetPaymentsProgram` | `AccountAPI\PaymentsProgram\Onboarding\GetPaymentsProgramOnboarding` |
| `InventoryAPI\InventoryItem\Listing\AddItems` | `TraditionalAPI\Listing\AddItems` |
| `MarketingAPI\PromotionReport\GetPromotionSummaryReport` | `MarketingAPI\PromotionSummaryReport\GetPromotionSummaryReport` |
| `AccountAPIv2\RateTable\UpdatePayoutPercentage` | `AccountAPIv2\PayoutSettings\UpdatePayoutPercentage` |
| Feed task classes in the wrong directories | `FeedAPI\InventoryTask\GetInventoryTasks`, `FeedAPI\OrderTask\GetOrderTask` and `FeedAPI\OrderTask\GetOrderTasks` |

The list operations `GetCampaigns` and `GetFeedTypes` now load separately from their singular
counterparts. `RenameStoreCategory` is distinct from `MoveStoreCategory`. Composer can now resolve
`MarketingAPI\Ad\BulkCreateAdsByInventoryReference` by its class name.

## Review constructors

- Pass `marketplaceId` to `CreateTask`, `FindEligibleItems` and `FindListingRecommendations`.
  Use named arguments to avoid shifting positional values. Catalog and Buy Marketing Beta accept an optional marketplace.
- Use `signingKeyId` for `GetSigningKey`. Pass the client certificate to `RegisterClient`.
- `GetKeywords` accepts an array or string in `adGroupId`. The wire parameter is `ad_group_ids`.
  `GetAudiences` sends `emailCampaignType`. `GetAdsByInventoryReference` sends `inventory_reference_id`.
- `GetAd` and `GetAds` support `fieldGroups`. `GetCampaigns` supports `marketplaceId`.
- Pass raw SKUs including `#`, `/` and `%`. Remove manual URL encoding. Missing path values throw
  `InvalidArgumentException` before the request is sent.
- `UpdateReturnPolicy` now sends its payload. `InitiateGuestCheckoutSession` and
  `FindListingRecommendations` accept an optional JSON payload. Video uploads send binary bytes.
- Store category, document and video validators now check the payload. Inventory and Feed pagination
  limits and video sizes are checked numerically. Handle Laravel validation errors before retrying.

```php
use Rat\eBaySDK\API\FeedAPI\Task\CreateTask;
use Rat\eBaySDK\API\InventoryAPI\Offer\GetOffers;
use Rat\eBaySDK\Enums\FormatType;
use Rat\eBaySDK\Enums\Marketplace;

$task = new CreateTask(marketplaceId: 'EBAY_DE', payload: $payload);
$offers = new GetOffers(
    sku: 'A/B#42',
    marketplaceId: Marketplace::EBAY_DE,
    format: FormatType::FIXED_PRICE,
);
```

## Check transport and authentication

Remove custom path fixes for Finances, guest checkout, bidding, store tasks, payments programs,
signing keys and report metadata. Update HTTP mocks for `CreateOrReplaceSalesTax` and
`UpdateDestination` (PUT) and `FindListingRecommendations` (POST). The client resolves
[hosts](/reference/enums/api-host) per operation and does not automatically follow redirects.

1. Merge [signing settings](/guide/configuration#http-message-signatures) into published configuration.
2. Check [token types](/reference/enums/authentication-type), scopes and sandbox credentials.
   The authorization command now reads cached credentials and honors `--dev-id`.
3. Review the [Trading XML defaults and response checks](/guide/requests).
4. Pass a concrete handler class to [SyncListingsService](/guide/services/sync-listings-service).
   Remove local PHPStan overrides for `handler()` once all installations use this SDK version.

## New coverage

The reference adds [Charity](/reference/buying-apis/charity-api), [member checkout](/reference/buying-apis/order-api-v1),
[eDelivery](/reference/selling-apis/edelivery-international-shipping-api), [Logistics](/reference/selling-apis/logistics-api),
[Post-Order](/reference/selling-apis/post-order-api) and [VeRO v2](/reference/selling-apis/vero-api-v2).
See [Fulfillment](/reference/selling-apis/fulfillment-api) for additional shipments,
[Marketing](/reference/selling-apis/marketing-api) for video ads and promotional offers,
and [Media](/reference/selling-apis/media-api) for post-order documents.

Run `php vendor/bin/pest tests/Unit` from the package checkout for offline checks.
