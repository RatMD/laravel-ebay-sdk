rat.md/laravel-ebay-sdk / Changelog
===================================

## Version 0.3.0 (Beta)
- Add: New `CharityOrg\GetCharityOrg` resource on CharityAPI.
- Add: New `CharityOrg\GetCharityOrgs` resource on CharityAPI.
- Add: New `ActualCosts\GetActualCosts` resource on EDeliveryInternationalShippingAPI.
- Add: New `AddressPreference\GetAddressPreferences` resource on EDeliveryInternationalShippingAPI.
- Add: New `AddressPreference\CreateAddressPreference` resource on EDeliveryInternationalShippingAPI.
- Add: New `Agents\GetAgents` resource on EDeliveryInternationalShippingAPI.
- Add: New `BatteryQualifications\GetBatteryQualifications` resource on EDeliveryInternationalShippingAPI.
- Add: New `Bundle\CancelBundle` resource on EDeliveryInternationalShippingAPI.
- Add: New `Bundle\CreateBundle` resource on EDeliveryInternationalShippingAPI.
- Add: New `Bundle\GetBundle` resource on EDeliveryInternationalShippingAPI.
- Add: New `Bundle\GetBundleLabel` resource on EDeliveryInternationalShippingAPI.
- Add: New `Complaint\CreateComplaint` resource on EDeliveryInternationalShippingAPI.
- Add: New `ConsignPreference\GetConsignPreferences` resource on EDeliveryInternationalShippingAPI.
- Add: New `ConsignPreference\CreateConsignPreference` resource on EDeliveryInternationalShippingAPI.
- Add: New `CpscProfiles\GetCpscProfiles` resource on EDeliveryInternationalShippingAPI.
- Add: New `DropoffSites\GetDropoffSites` resource on EDeliveryInternationalShippingAPI.
- Add: New `HandoverSheet\GetHandoverSheet` resource on EDeliveryInternationalShippingAPI.
- Add: New `Labels\GetLabels` resource on EDeliveryInternationalShippingAPI.
- Add: New `Package\BulkCancelPackages` resource on EDeliveryInternationalShippingAPI.
- Add: New `Package\BulkConfirmPackages` resource on EDeliveryInternationalShippingAPI.
- Add: New `Package\BulkDeletePackages` resource on EDeliveryInternationalShippingAPI.
- Add: New `Package\CancelPackage` resource on EDeliveryInternationalShippingAPI.
- Add: New `Package\ClonePackage` resource on EDeliveryInternationalShippingAPI.
- Add: New `Package\ConfirmPackage` resource on EDeliveryInternationalShippingAPI.
- Add: New `Package\CreatePackage` resource on EDeliveryInternationalShippingAPI.
- Add: New `Package\GetPackage` resource on EDeliveryInternationalShippingAPI.
- Add: New `Package\DeletePackage` resource on EDeliveryInternationalShippingAPI.
- Add: New `Package\GetPackagesByLineItemID` resource on EDeliveryInternationalShippingAPI.
- Add: New `Services\GetServices` resource on EDeliveryInternationalShippingAPI.
- Add: New `Tracking\GetTracking` resource on EDeliveryInternationalShippingAPI.
- Add: New `Order\ShippingFulfillment\CreateAdditionalShippingFulfillment` resource on FulfillmentAPI.
- Add: New `Shipment\CancelShipment` resource on LogisticsAPI.
- Add: New `Shipment\CreateFromShippingQuote` resource on LogisticsAPI.
- Add: New `Shipment\DownloadLabelFile` resource on LogisticsAPI.
- Add: New `Shipment\GetShipment` resource on LogisticsAPI.
- Add: New `ShippingQuote\CreateShippingQuote` resource on LogisticsAPI.
- Add: New `ShippingQuote\GetShippingQuote` resource on LogisticsAPI.
- Add: New `Ad\UpsertVideoAdsPreferences` resource on MarketingAPI.
- Add: New `Ad\BulkUpsertVideoAdsPreferences` resource on MarketingAPI.
- Add: New `SellerPromotionalOffers\GetSellerPromotionalOffers` resource on MarketingAPI.
- Add: New `SellerPromotionalOffers\ActivatePromotion` resource on MarketingAPI.
- Add: New `PostOrder\DownloadPostOrderDocument` resource on MediaAPI.
- Add: New `PostOrder\RemovePostOrderDocument` resource on MediaAPI.
- Add: New `PostOrder\UploadPostOrderDocument` resource on MediaAPI.
- Add: New `CheckoutSession\ApplyCoupon` resource on OrderAPIv1.
- Add: New `CheckoutSession\GetCheckoutSession` resource on OrderAPIv1.
- Add: New `CheckoutSession\InitiateCheckoutSession` resource on OrderAPIv1.
- Add: New `CheckoutSession\PlaceOrder` resource on OrderAPIv1.
- Add: New `CheckoutSession\RemoveCoupon` resource on OrderAPIv1.
- Add: New `CheckoutSession\UpdateAddonServicesStatus` resource on OrderAPIv1.
- Add: New `CheckoutSession\UpdateQuantity` resource on OrderAPIv1.
- Add: New `CheckoutSession\UpdateShippingAddress` resource on OrderAPIv1.
- Add: New `CheckoutSession\UpdateShippingOption` resource on OrderAPIv1.
- Add: New `PurchaseOrder\GetPurchaseOrder` resource on OrderAPIv1.
- Add: New `Cancellation\CheckCancellationEligibility` resource on PostOrderAPI.
- Add: New `Cancellation\GetCancellation` resource on PostOrderAPI.
- Add: New `Cancellation\CreateCancellationRequest` resource on PostOrderAPI.
- Add: New `Cancellation\SearchCancellations` resource on PostOrderAPI.
- Add: New `Cancellation\ApproveCancellation` resource on PostOrderAPI.
- Add: New `Cancellation\RejectCancellation` resource on PostOrderAPI.
- Add: New `CaseManagement\AppealCaseDecision` resource on PostOrderAPI.
- Add: New `CaseManagement\GetCase` resource on PostOrderAPI.
- Add: New `CaseManagement\SearchCases` resource on PostOrderAPI.
- Add: New `Inquiry\SendInquiryMessage` resource on PostOrderAPI.
- Add: New `Inquiry\EscalateInquiry` resource on PostOrderAPI.
- Add: New `Inquiry\GetInquiry` resource on PostOrderAPI.
- Add: New `Inquiry\IssueInquiryRefund` resource on PostOrderAPI.
- Add: New `Inquiry\ProvideInquiryShipmentInfo` resource on PostOrderAPI.
- Add: New `Inquiry\SearchInquiries` resource on PostOrderAPI.
- Add: New `Return\CreateReturnRequest` resource on PostOrderAPI.
- Add: New `Return\GetReturn` resource on PostOrderAPI.
- Add: New `Return\SearchReturns` resource on PostOrderAPI.
- Add: New `Return\EscalateReturn` resource on PostOrderAPI.
- Add: New `Return\ProcessReturnRequest` resource on PostOrderAPI.
- Add: New `Return\MarkItemReceived` resource on PostOrderAPI.
- Add: New `Return\IssueReturnRefund` resource on PostOrderAPI.
- Add: New `Return\GetShipmentTrackingInfo` resource on PostOrderAPI.
- Add: New `Return\SendReturnMessage` resource on PostOrderAPI.
- Add: New `Return\AddShippingLabelInfo` resource on PostOrderAPI.
- Add: New `Return\UploadReturnFile` resource on PostOrderAPI.
- Add: New `Return\GetReturnFiles` resource on PostOrderAPI.
- Add: New `Return\GetReturnPreferences` resource on PostOrderAPI.
- Add: New `Return\SetReturnPreferences` resource on PostOrderAPI.
- Add: New `VeroReasonCode\GetVeroReasonCode` resource on VeROAPIv2.
- Add: New `VeroReasonCode\GetVeroReasonCodes` resource on VeROAPIv2.
- Add: New `ReportVeroViolations\ReportVeroViolations` resource on VeROAPIv2.
- Add: New `VeroReport\GetVeroReport` resource on VeROAPIv2.
- Add: New `VeroReportItems\GetVeroReportItems` resource on VeROAPIv2.
- Add: Resolve OAuth and legacy request schemes through `AuthenticationType`.
- Add: Support scoped application tokens for Buy, Feedback and VeRO requests.
- Add: Support application-level subscriptions and public feedback reads with `useApplicationToken()`.
- Add: Support mutual TLS certificates on `RegisterClient`.
- Add: Support Ed25519 and RSA HTTP signatures on Finances, GetAccount, IssueRefund and applicable Post-Order requests.
- Add: Add `EBAY_SIGNATURE_KEY` and `EBAY_PRIVATE_KEY` configuration options.
- Add: Add an optional JSON payload to `InitiateGuestCheckoutSession` and `FindListingRecommendations`.
- Add: Add the marketplace header to `FindListingRecommendations`, `FindEligibleItems` and `CreateTask`.
- Add: Support the optional marketplace header on CatalogAPI and MarketingBetaAPI resources.
- Add: Support `fieldgroups` on `GetAd` and `GetAds`.
- Add: Support `marketplace_id` on `GetCampaigns`.
- Add: Support multiple ad group IDs on `GetKeywords`.
- Add: Support optional content ranges on binary video uploads.
- Add: Support XML attributes and element values with `@attributes` and `@value`.
- Add: Add `Response::header()` for case-insensitive header lookups.
- Add: Add `successful()`, `failed()`, `partiallyFailed()` and `throw()` for HTTP, Trading and bulk results.
- Add: Expose the configured client through `SyncOrdersService::getClient()`.
- Add: Add offline tests for request discovery, serialization, validation, authentication, signing and responses.
- Add: Package documentation with a migration guide and API retirement dates in `docs/`.
- Add: Use Fur cards with soft buttons for the developer guides on the documentation homepage.
- Add: Link to Packagist from the documentation header and footer with the Laravel icon.
- Update: Build VitePress and publish the documentation to GitHub Pages with `vitepress.yml`.
- Update: Keep the main Reference and Changelog sidebar groups open and collapse their subgroups by default.
- Update: Show the three Laravel packages and a single All projects link in the project menu.
- Update: Reorder the Guide sidebar and move the upgrade guide to the end of the section.
- Update: Apply eBay brand colours and match the rat.select homepage heading typography.
- Update: Redesign the documentation homepage and share branded social links between the header and footer.
- Update: Use the Laravel favicon for browser tabs, Apple touch icons and web app shortcuts.
- Update: Use the rat.md VitePress theme with a softer Laravel red and rat.md yellow for the SDK documentation.
- Update: Centralize sandbox and production URLs in `ApiHost`.
- Update: Select application tokens for Browse, Buy Feed, Buy Marketing, Charity, Deal and guest checkout requests.
- Update: Select application tokens for Key Management, Metadata, Taxonomy, Translation and VeRO requests.
- Update: Select application tokens for application rate limits, report metadata and application notifications.
- Update: Use certificate authentication without a bearer token on `RegisterClient`.
- Update: Use the IAF authorization scheme for Post-Order requests.
- Update: Use `X-EBAY-API-IAF-TOKEN` for OAuth Trading requests.
- Update: Keep application credentials separate for legacy token management.
- Update: Update the default Trading compatibility level to 1489.
- Update: Default `DetailLevel` to `ReturnAll` only for `GetSellerList`.
- Update: Use binary streams and automatic content lengths for `UploadVideo`.
- Update: Use the TSV and JSON Accept header on FeedBetaAPI downloads.
- Update: Encode raw path parameters centrally and reject unresolved placeholders.
- Update: Inspect requests offline with redacted authentication headers.
- Update: Disable automatic redirects for authenticated API requests.
- Update: Validate concrete handler classes in `SyncListingsService`.
- Update: Rename `GetLastResultFile` to `GetLatestResultFile`.
- Update: Rename `GetAllClassifiedLeadsByItemId` to `GetClassifiedLeadsByItemId`.
- Update: Rename AccountAPIv2 `GetRateTables` to `GetRateTable`.
- Update: Rename the onboarding request to `GetPaymentsProgramOnboarding`.
- Update: Deprecate and block Trading VeRO calls as of 2026-02-02.
- Update: Deprecate and block ComplianceAPI resources as of 2026-03-30.
- Update: Document the 2026-03-31 shutdown of `LaunchCampaign` and `SetupQuickCampaign`.
- Update: Deprecate and block `GetCategories` as of 2026-04-15.
- Update: Deprecate and block `GetCategoryFeatures` as of 2026-06-04.
- Update: Mark the `ItemMarkedPaid` notification as retired on 2026-06-22.
- Update: Deprecate and block `GetAdFormatLeads` as of 2026-09-21.
- Update: Deprecate `ShoppingCartItemEndingSoon` for 2027-01-11.
- Update: Deprecate `GetShippingDiscountProfiles` and `SetShippingDiscountProfiles` for 2027-01-19.
- Update: Deprecate `GetItemFeed`, `GetItemGroupFeed` and `GetItemPriorityFeed` for 2027-05-17.
- Update: Deprecate `AddOrder`, `GetItemTransactions` and `SendInvoice` for 2027-06-30.
- Update: Deprecate Trading `GetOrders`, `CompleteSale` and `GeteBayDetails` for 2027-06-30.
- Update: Deprecate `CheckoutBuyerRequestsTotal` and `AuctionCheckoutComplete` for 2027-06-30.
- Update: Document token selection, signing, XML options and offline tests in the README.
- Update: Deprecate Trading `AddToItemDescription` and throw `DecommissionedException` from 2027-06-30.
- Update: Deprecate Trading `AddItem` and throw `DecommissionedException` from 2027-06-30.
- Update: Deprecate Trading `AddFixedPriceItem` and throw `DecommissionedException` from 2027-06-30.
- Update: Deprecate Trading `AddItems` and throw `DecommissionedException` from 2027-06-30.
- Update: Deprecate Trading `EndItem` and throw `DecommissionedException` from 2027-06-30.
- Update: Deprecate Trading `VerifyAddItem` and throw `DecommissionedException` from 2027-06-30.
- Update: Deprecate Trading `VerifyAddFixedPriceItem` and throw `DecommissionedException` from 2027-06-30.
- Update: Deprecate Trading `AddSecondChanceItem` and throw `DecommissionedException` from 2027-06-30.
- Update: Deprecate Trading `VerifyAddSecondChanceItem` and throw `DecommissionedException` from 2027-06-30.
- Update: Deprecate Trading `ReviseItem` and throw `DecommissionedException` from 2027-06-30.
- Update: Deprecate Trading `ReviseFixedPriceItem` and throw `DecommissionedException` from 2027-06-30.
- Update: Deprecate Trading `ReviseInventoryStatus` and throw `DecommissionedException` from 2027-06-30.
- Update: Deprecate Trading `RelistItem` and throw `DecommissionedException` from 2027-06-30.
- Update: Deprecate Trading `RelistFixedPriceItem` and throw `DecommissionedException` from 2027-06-30.
- Update: Deprecate Trading `VerifyRelistItem` and throw `DecommissionedException` from 2027-06-30.
- Update: Deprecate Trading `EndFixedPriceItem` and throw `DecommissionedException` from 2027-06-30.
- Update: Deprecate Trading `EndItems` and throw `DecommissionedException` from 2027-06-30.
- Fix: Load API release notes and sidebar links by default in local documentation builds.
- Fix: Correct the handler class-string on `SyncListingsService`, `SyncListingsJob` and `SyncListingsContext`.
- Fix: Read the correct developer ID and cached credentials in `AuthorizeCommand`.
- Fix: Correct the Condition return types and Environment constructor documentation.
- Fix: Correct all eleven FinancesAPI paths and use the billing activity host override.
- Fix: Correct all eight OrderAPI v2 paths and distinguish checkout from purchase order hosts.
- Fix: Correct the bidding paths on `GetBidding` and `PlaceProxyBid`.
- Fix: Use the API host specified for document uploads and retrieval.
- Fix: Use PUT for `CreateOrReplaceSalesTax` and `UpdateDestination`.
- Fix: Use POST for `FindListingRecommendations`.
- Fix: Correct the plural task path on `GetStoreTask`.
- Fix: Include the report type in `GetReportMetadataForReportType`.
- Fix: Resolve both payment program path parameters on the standard and onboarding requests.
- Fix: Use `signingKeyId` on `GetSigningKey`.
- Fix: Correct the class declarations of `GetCampaigns`, `GetFeedTypes` and `RenameStoreCategory`.
- Fix: Correct the namespaces of `AddItems`, `GetPromotionSummaryReport` and `UpdatePayoutPercentage`.
- Fix: Correct the namespaces of `GetInventoryTasks`, `GetOrderTask` and `GetOrderTasks`.
- Fix: Correct the filename of `BulkCreateAdsByInventoryReference`.
- Fix: Pass the selected marketplace and format to `GetOffers`.
- Fix: Correct `inventory_reference_id` on `GetAdsByInventoryReference`.
- Fix: Use `ad_group_ids` on `GetKeywords` and `emailCampaignType` on `GetAudiences`.
- Fix: Send the supplied JSON payload on `UpdateReturnPolicy`.
- Fix: Validate category payloads on `AddStoreCategory`, `MoveStoreCategory` and `RenameStoreCategory`.
- Fix: Validate document and video payloads on `CreateDocument`, `CreateDocumentFromUrl` and `CreateVideo`.
- Fix: Validate numeric size and pagination limits on Media, Feed and Inventory resources.
- Fix: Separate multiple filters in `FilterQuery`.
- Fix: Cast Stringable query values directly to strings.
- Fix: Serialize XML booleans and backed enums and escape attribute values.
- Fix: Avoid duplicate Trading defaults in array and raw XML payloads.
- Fix: Restore the previous libxml error mode after parsing responses.
- Fix: Return the first Location header value from `Response::location()`.
- Fix: Distinguish Trading warnings from errors and collect bulk response messages.
- Fix: Capture multipart streams in request inspection.
- Fix: Correct resource comments, HTTP method summaries and constructor annotations.
- Fix: Correct documentation links for return policies, tasks, topics and product compatibility.
- Fix: Correct the schedule template and listing recommendation documentation links.
- Remove: Drop the separate server deployment, domain redirect and deployment guide.
- Remove: Remove the trailing slash from the IdentityAPI `GetUser` path.
- Remove: Remove manual SKU escaping from InventoryAPI requests.
- Remove: Remove the bearer header and embedded OAuth credentials from Trading requests.
- Remove: Remove the multipart envelope from video uploads.

## Version 0.2.2 (Alpha)
- Add: Support for Laravel 13.
- Update: Decommissioned `Campaign\LaunchCampaign` resource as of MarketingAPI v1.23.0.
- Update: Decommissioned `Campaign\SetupQuickCampaign` resource as of MarketingAPI v1.23.0.
- Update: Support settings `--dev-id` on `AuthorizeCommand` Artisan command.
- Update: Support new `--testing` argument on `AuthorizeCommand` Artisan command.
- Fix: Testing environment.
- Fix: Remove invalid `marketplace_id` query on `AdvertisingEligibility\GetAdvertisingEligibility` AccountAPI resource.

## Version 0.2.1 (Alpha)
- Add: New `OrderEarnings\GetOrderEarnings` resource as of FinancesAPI v1.19.0.
- Add: New `OrderEarnings\GtOrderEarningsById` resource as of FinancesAPI v1.19.0.
- Add: New `OrderEarnings\GetOrderEarningsSummary` resource as of FinancesAPI v1.19.0.

## Version 0.2.0 (Alpha)
- Add: New Marketplace Deletion Service / Controller and routes.
- Add: New `MarketplaceAccountDeletionReceived` event to handle Marketplace Deletions.
- Add: New `ebay:marketplace-token` / `GenerateMarketplaceDeletionTokenCommand` command to generate a verification token.
- Add: New `CombinedShippingRules\CreateCalculatedShippingRules` resource as of AccountAPI v2.2.0.
- Add: New `CombinedShippingRules\CreateFlatShippingRules` resource as of AccountAPI v2.2.0.
- Add: New `CombinedShippingRules\CreatePromotionalShippingRule` resource as of AccountAPI v2.2.0.
- Add: New `CombinedShippingRules\GetCombinedShippingRules` resource as of AccountAPI v2.2.0.
- Add: New `CombinedShippingRules\UpdateCalculatedShippingRules` resource as of AccountAPI v2.2.0.
- Add: New `CombinedShippingRules\UpdateCombinedPayments` resource as of AccountAPI v2.2.0.
- Add: New `CombinedShippingRules\UpdateFlatShippingRules` resource as of AccountAPI v2.2.0.
- Add: New `CombinedShippingRules\UpdatePromotionalShippingRule` resource as of AccountAPI v2.2.0.
- Add: New `UserPreferences\GetUserPreferences` resource as of AccountAPI v2.2.0.
- Add: New `UserPreferences\SetUserPreferences` resource as of AccountAPI v2.2.0.
- Add: New `BillingActivity\GetBillingActivities` resource as of FinancesAPI v1.18.0.
- Add: New `Marketplace\GetMinimumListingPricePolicies` resource as of MetadataAPI v1.13.0.
- Update: Remove `Dispatchable` / `InteractsWithSockets` stub remaining from notifications / events.
- Fix: Deprecated / Wrong `OAuthAuthentication` instance on `AuthorizeCommand`.

## Version 0.1.8 (Alpha)
- Fix: Wrong baseUrl used on `FulfillmentAPI\Order\*` APIs.
- Fix: Wrong PATHs used on `FulfillmentAPI\*` APIs.

## Version 0.1.7 (Alpha)
- Fix: page number never increase on `SyncListingsService` payload.

## Version 0.1.6 (Alpha)
- Add: New `timeout(int $seconds, bool $failOnTimeout)` method to control the timeout handling on the passed job.
- Add: New `onFailed(?Throwable $exception, SyncListingsContext $context)` method on `SyncListingsHandler`.
- Update: `try {} catch {}` wrapper around primary `SyncListingsHandler` callbacks.
- Fix: `onFinish` callback on `SyncListingsHandler` has never been called.

## Version 0.1.5 (Alpha)
- Fix: Ensure `int` typing on `TraditionalAPIRequest::siteId`.

## Version 0.1.4 (Alpha)
- Fix: Typo `sideId()` on `TraditionalAPIRequest` method name.
- Fix: Access to protected properties on `TraditionalAPIRequest`.

## Version 0.1.3 (Alpha)
- Fix: Set `"default"` queue name, when not set. 

## Version 0.1.2 (Alpha)
- Fix: `Environment` namespace.

## Version 0.1.1 (Alpha)
- Fix: `Environment` namespace.

## Version 0.1.0 (Alpha)
- Initial Release.
