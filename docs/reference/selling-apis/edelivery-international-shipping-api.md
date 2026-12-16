---
outline: deep
---

# eDelivery International Shipping API

<DocsBadge path="https://developer.ebay.com/develop/api/spec/edelivery_international_shipping_api.json" />

Create packages, arrange handover and retrieve labels, tracking and costs. This program requires eDelivery access and the `https://api.ebay.com/oauth/scope/sell.edelivery` scope.

## ActualCosts

### GetActualCosts <DocsBadge path="https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/actual_costs/getActualCosts" />

<ResourcePath method="GET">/sell/edelivery_international_shipping/v1/actual_costs</ResourcePath>

User token · `api.ebay.com`

Retrieve charges for tracking numbers or a transaction date range.

```php
use Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\ActualCosts\GetActualCosts;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetActualCosts(
    trackingNumbers: $trackingNumbers, // ?string = null
    transBeginTime: $transBeginTime, // ?string = null
    transEndTime: $transEndTime, // ?string = null
);
$response = $client->execute($request);
```

## AddressPreference

### CreateAddressPreference <DocsBadge path="https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/address_preference/createAddressPreference" />

<ResourcePath method="POST">/sell/edelivery_international_shipping/v1/address_preference</ResourcePath>

User token · `api.ebay.com`

Save an address for subsequent shipments.

```php
use Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\AddressPreference\CreateAddressPreference;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new CreateAddressPreference(
    payload: $payload, // array
);
$response = $client->execute($request);
```

### GetAddressPreferences <DocsBadge path="https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/address_preference/getAddressPreferences" />

<ResourcePath method="GET">/sell/edelivery_international_shipping/v1/address_preference</ResourcePath>

User token · `api.ebay.com`

List saved shipping addresses.

```php
use Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\AddressPreference\GetAddressPreferences;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetAddressPreferences();
$response = $client->execute($request);
```

## Agents

### GetAgents <DocsBadge path="https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/agents/getAgents" />

<ResourcePath method="GET">/sell/edelivery_international_shipping/v1/agents</ResourcePath>

User token · `api.ebay.com`

List available shipping agents.

```php
use Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\Agents\GetAgents;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetAgents(
    limit: $limit, // ?int = null
    offset: $offset, // ?int = null
);
$response = $client->execute($request);
```

## BatteryQualifications

### GetBatteryQualifications <DocsBadge path="https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/battery_qualifications/getBatteryQualifications" />

<ResourcePath method="GET">/sell/edelivery_international_shipping/v1/battery_qualifications</ResourcePath>

User token · `api.ebay.com`

List battery qualifications for package declarations.

```php
use Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\BatteryQualifications\GetBatteryQualifications;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetBatteryQualifications(
    limit: $limit, // ?int = null
    offset: $offset, // ?int = null
);
$response = $client->execute($request);
```

## Bundle

### CancelBundle <DocsBadge path="https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/bundle/cancelBundle" />

<ResourcePath method="POST">/sell/edelivery_international_shipping/v1/bundle/{bundleId}/cancel</ResourcePath>

User token · `api.ebay.com`

Cancel an existing bundle by ID.

```php
use Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\Bundle\CancelBundle;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new CancelBundle(
    bundleId: $bundleId, // string
);
$response = $client->execute($request);
```

### CreateBundle <DocsBadge path="https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/bundle/createBundle" />

<ResourcePath method="POST">/sell/edelivery_international_shipping/v1/bundle</ResourcePath>

User token · `api.ebay.com`

Group packages for handover.

```php
use Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\Bundle\CreateBundle;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new CreateBundle(
    payload: $payload, // array
);
$response = $client->execute($request);
```

### GetBundle <DocsBadge path="https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/bundle/getBundle" />

<ResourcePath method="GET">/sell/edelivery_international_shipping/v1/bundle/{bundleId}</ResourcePath>

User token · `api.ebay.com`

Read the status and contents of a bundle.

```php
use Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\Bundle\GetBundle;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetBundle(
    bundleId: $bundleId, // string
);
$response = $client->execute($request);
```

### GetBundleLabel <DocsBadge path="https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/bundle/getBundleLabel" />

<ResourcePath method="GET">/sell/edelivery_international_shipping/v1/bundle/{bundleId}/label</ResourcePath>

User token · `api.ebay.com`

Retrieve the label for a bundle.

```php
use Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\Bundle\GetBundleLabel;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetBundleLabel(
    bundleId: $bundleId, // string
);
$response = $client->execute($request);
```

## Complaint

### CreateComplaint <DocsBadge path="https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/complaint/createComplaint" />

<ResourcePath method="POST">/sell/edelivery_international_shipping/v1/complaint</ResourcePath>

User token · `api.ebay.com`

Submit a shipping complaint with the supporting details in the payload.

```php
use Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\Complaint\CreateComplaint;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new CreateComplaint(
    payload: $payload, // array
);
$response = $client->execute($request);
```

## ConsignPreference

### CreateConsignPreference <DocsBadge path="https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/consign_preference/createConsignPreference" />

<ResourcePath method="POST">/sell/edelivery_international_shipping/v1/consign_preference</ResourcePath>

User token · `api.ebay.com`

Save consignment settings for future packages.

```php
use Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\ConsignPreference\CreateConsignPreference;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new CreateConsignPreference(
    payload: $payload, // array
);
$response = $client->execute($request);
```

### GetConsignPreferences <DocsBadge path="https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/consign_preference/getConsignPreferences" />

<ResourcePath method="GET">/sell/edelivery_international_shipping/v1/consign_preference</ResourcePath>

User token · `api.ebay.com`

Retrieve saved consignment preferences.

```php
use Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\ConsignPreference\GetConsignPreferences;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetConsignPreferences();
$response = $client->execute($request);
```

## CpscProfiles

### GetCpscProfiles <DocsBadge path="https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/cpsc_profiles/getCpscProfiles" />

<ResourcePath method="GET">/sell/edelivery_international_shipping/v1/cpsc_profiles</ResourcePath>

User token · `api.ebay.com`

List the available CPSC profiles.

```php
use Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\CpscProfiles\GetCpscProfiles;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetCpscProfiles(
    limit: $limit, // ?int = null
    offset: $offset, // ?int = null
);
$response = $client->execute($request);
```

## DropoffSites

### GetDropoffSites <DocsBadge path="https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/dropoff_sites/getDropoffSites" />

<ResourcePath method="GET">/sell/edelivery_international_shipping/v1/dropoff_sites</ResourcePath>

User token · `api.ebay.com`

Look up available drop-off locations.

```php
use Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\DropoffSites\GetDropoffSites;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetDropoffSites(
    limit: $limit, // ?int = null
    offset: $offset, // ?int = null
);
$response = $client->execute($request);
```

## HandoverSheet

### GetHandoverSheet <DocsBadge path="https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/handover_sheet/getHandoverSheet" />

<ResourcePath method="GET">/sell/edelivery_international_shipping/v1/handover_sheet</ResourcePath>

User token · `api.ebay.com`

Generate a handover sheet for the specified tracking numbers.

```php
use Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\HandoverSheet\GetHandoverSheet;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetHandoverSheet(
    trackingNumbers: $trackingNumbers, // string
);
$response = $client->execute($request);
```

## Labels

### GetLabels <DocsBadge path="https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/labels/getLabels" />

<ResourcePath method="GET">/sell/edelivery_international_shipping/v1/labels</ResourcePath>

User token · `api.ebay.com`

Retrieve shipping labels with the selected print preference and page size.

```php
use Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\Labels\GetLabels;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetLabels(
    trackingNumbers: $trackingNumbers, // string
    pageSize: $pageSize, // ?int = null
    printPreference: $printPreference, // ?string = null
);
$response = $client->execute($request);
```

## Package

### BulkCancelPackages <DocsBadge path="https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/package/bulkCancelPackages" />

<ResourcePath method="POST">/sell/edelivery_international_shipping/v1/package/bulk_cancel_packages</ResourcePath>

User token · `api.ebay.com`

Cancel several packages in one request. Check each result before retrying.

```php
use Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\Package\BulkCancelPackages;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new BulkCancelPackages(
    payload: $payload, // array
);
$response = $client->execute($request);
```

### BulkConfirmPackages <DocsBadge path="https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/package/bulkConfirmPackages" />

<ResourcePath method="POST">/sell/edelivery_international_shipping/v1/package/bulk_confirm_packages</ResourcePath>

User token · `api.ebay.com`

Confirm several packages. Keep the individual package results.

```php
use Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\Package\BulkConfirmPackages;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new BulkConfirmPackages(
    payload: $payload, // array
);
$response = $client->execute($request);
```

### BulkDeletePackages <DocsBadge path="https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/package/bulkDeletePackages" />

<ResourcePath method="POST">/sell/edelivery_international_shipping/v1/package/bulk_delete_packages</ResourcePath>

User token · `api.ebay.com`

Delete multiple eligible packages in a single request.

```php
use Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\Package\BulkDeletePackages;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new BulkDeletePackages(
    payload: $payload, // array
);
$response = $client->execute($request);
```

### CancelPackage <DocsBadge path="https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/package/cancelPackage" />

<ResourcePath method="POST">/sell/edelivery_international_shipping/v1/package/{packageId}/cancel</ResourcePath>

User token · `api.ebay.com`

Cancel one package by ID.

```php
use Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\Package\CancelPackage;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new CancelPackage(
    packageId: $packageId, // string
);
$response = $client->execute($request);
```

### ClonePackage <DocsBadge path="https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/package/clonePackage" />

<ResourcePath method="POST">/sell/edelivery_international_shipping/v1/package/{packageId}/clone</ResourcePath>

User token · `api.ebay.com`

Create a copy of an existing package.

```php
use Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\Package\ClonePackage;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new ClonePackage(
    packageId: $packageId, // string
);
$response = $client->execute($request);
```

### ConfirmPackage <DocsBadge path="https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/package/confirmPackage" />

<ResourcePath method="POST">/sell/edelivery_international_shipping/v1/package/{packageId}/confirm</ResourcePath>

User token · `api.ebay.com`

Confirm the package before handover.

```php
use Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\Package\ConfirmPackage;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new ConfirmPackage(
    packageId: $packageId, // string
);
$response = $client->execute($request);
```

### CreatePackage <DocsBadge path="https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/package/createPackage" />

<ResourcePath method="POST">/sell/edelivery_international_shipping/v1/package</ResourcePath>

User token · `api.ebay.com`

Create a package from shipment details.

```php
use Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\Package\CreatePackage;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new CreatePackage(
    payload: $payload, // array
);
$response = $client->execute($request);
```

### DeletePackage <DocsBadge path="https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/package/deletePackage" />

<ResourcePath method="DELETE">/sell/edelivery_international_shipping/v1/package/{packageId}</ResourcePath>

User token · `api.ebay.com`

Delete an eligible package by ID.

```php
use Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\Package\DeletePackage;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new DeletePackage(
    packageId: $packageId, // string
);
$response = $client->execute($request);
```

### GetPackage <DocsBadge path="https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/package/getPackage" />

<ResourcePath method="GET">/sell/edelivery_international_shipping/v1/package/{packageId}</ResourcePath>

User token · `api.ebay.com`

Retrieve one package and its current status.

```php
use Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\Package\GetPackage;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetPackage(
    packageId: $packageId, // string
);
$response = $client->execute($request);
```

### GetPackagesByLineItemID <DocsBadge path="https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/package/getPackagesByLineItemID" />

<ResourcePath method="GET">/sell/edelivery_international_shipping/v1/package/{orderLineItemId}/item</ResourcePath>

User token · `api.ebay.com`

Find packages associated with a specific order line item.

```php
use Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\Package\GetPackagesByLineItemID;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetPackagesByLineItemID(
    orderLineItemId: $orderLineItemId, // string
);
$response = $client->execute($request);
```

## Services

### GetServices <DocsBadge path="https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/services/getServices" />

<ResourcePath method="GET">/sell/edelivery_international_shipping/v1/services</ResourcePath>

User token · `api.ebay.com`

List available shipping services.

```php
use Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\Services\GetServices;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetServices(
    limit: $limit, // ?int = null
    offset: $offset, // ?int = null
);
$response = $client->execute($request);
```

## Tracking

### GetTracking <DocsBadge path="https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/tracking/getTracking" />

<ResourcePath method="GET">/sell/edelivery_international_shipping/v1/tracking</ResourcePath>

User token · `api.ebay.com`

Look up tracking events for a shipment.

```php
use Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\Tracking\GetTracking;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetTracking(
    trackingNumber: $trackingNumber, // string
);
$response = $client->execute($request);
```
