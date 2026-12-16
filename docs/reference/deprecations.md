# Deprecations and replacements

Check the [eBay retirement schedule](https://developer.ebay.com/develop/get-started/api-deprecation-status)
and [migration guide](https://developer.ebay.com/develop/guides/sell/modern-apis-migration-guide)
before a release. Dates below describe SDK 0.3.0. All dates use YYYY-MM-DD.

## Retired requests

Constructing any of these ten classes throws `Rat\eBaySDK\Exceptions\DecommissionedException`
before authentication. Disabling request validation does not bypass this check.

| Retired | Requests | Replacement |
| --- | --- | --- |
| 2026-02-02 | `GetVeROReportStatus`, `GetVeROReasonCodeDetails`, `VeROReportItems` | [VeRO v2](/reference/selling-apis/vero-api-v2) |
| 2026-03-30 | `GetListingViolations`, `GetListingViolationsSummary` | Remove Compliance API calls. |
| 2026-03-31 | `LaunchCampaign`, `SetupQuickCampaign` | Review [Marketing campaign creation](/reference/selling-apis/marketing-api). |
| 2026-04-15 | `GetCategories` | [Taxonomy](/reference/selling-apis/taxonomy-api) |
| 2026-06-04 | `GetCategoryFeatures` | [Metadata](/reference/selling-apis/metadata-api) |
| 2026-09-21 | `GetAdFormatLeads` | [Leads](/reference/selling-apis/leads-api) |

Nine discontinued Post-Order operations have no SDK wrapper. On 2026-03-02 eBay retired
cancellation refund confirmation, case closure, case refunds, case shipment information and
case return address submission. On 2026-03-16 it retired inquiry creation, closure, refund
confirmation and refund information submission.

## Scheduled requests

| Date | Affected classes | Migration |
| --- | --- | --- |
| 2027-01-19 | `GetShippingDiscountProfiles`, `SetShippingDiscountProfiles` | [Account v2 combined shipping rules](/reference/selling-apis/account-api-v2) |
| 2027-05-17 | Buy Feed Beta `GetItemFeed`, `GetItemGroupFeed`, `GetItemPriorityFeed` | [Buy Feed v1](/reference/buying-apis/feed-api) |
| 2027-06-30 | Trading `GetOrders`, `GetItemTransactions` | [Fulfillment](/reference/selling-apis/fulfillment-api) for paid orders. Check Order and Item Commitment coverage for unpaid orders. |
| 2027-06-30 | `AddOrder`, `SendInvoice` | Review the purchase quote workflow in the eBay migration guide. |
| 2027-06-30 | `CompleteSale` | Separate payment, shipment and feedback updates. |
| 2027-06-30 | `GeteBayDetails` | Use the applicable Metadata and shipping resources. |

These dates are deprecation notices. The SDK adds a timed constructor check only for the
listing operations below. The shipping date follows the [method reference](https://developer.ebay.com/devzone/xml/Docs/Reference/ebay/GetShippingDiscountProfiles.html).
The Fulfillment API class `GetOrders` is separate from the deprecated Trading call.

## Trading listings on 2027-06-30

From midnight UTC, the following 17 constructors throw `DecommissionedException`.
Review the [Listing API](https://developer.ebay.com/develop/api/sell/listing) and
[Sell Feed](/reference/selling-apis/feed-api) for bulk workflows. This SDK does not implement GraphQL.

| Action | Affected classes |
| --- | --- |
| Create | `AddItem`, `AddFixedPriceItem`, `AddItems`, `AddSecondChanceItem` |
| Revise | `AddToItemDescription`, `ReviseItem`, `ReviseFixedPriceItem`, `ReviseInventoryStatus` |
| End | `EndItem`, `EndFixedPriceItem`, `EndItems` |
| Relist | `RelistItem`, `RelistFixedPriceItem` |
| Validate | `VerifyAddItem`, `VerifyAddFixedPriceItem`, `VerifyRelistItem`, `VerifyAddSecondChanceItem` |

## Platform notifications

| Date | Event | Action |
| --- | --- | --- |
| 2026-06-22 | `ItemMarkedPaid` | Remove dependencies on this retired event. |
| 2027-01-11 | `ShoppingCartItemEndingSoon` | Retire the listener. |
| 2027-06-30 | `CheckoutBuyerRequestsTotal` | Subscribe to `BUYER_REQUESTED_PURCHASE_QUOTE`. |
| 2027-06-30 | `AuctionCheckoutComplete` | Subscribe to `ORDER_CONFIRMATION`. |

See the [Notification API](/reference/selling-apis/notification-api) for managing subscriptions.
