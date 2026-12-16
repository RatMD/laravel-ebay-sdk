---
outline: deep
---

# VeRO API v2

<DocsBadge path="https://developer.ebay.com/develop/api/spec/vero_api_v2.json" />

Members of eBay’s Verified Rights Owner program can look up reason codes and report suspected infringement. The application token uses the `commerce.vero` scope.

## ReportVeroViolations

### ReportVeroViolations <DocsBadge path="https://developer.ebay.com/develop/api/sell/vero_public_apis/report_vero_violations/reportVeroViolations" />

<ResourcePath method="POST">/commerce/vero/v2/report_vero_violations</ResourcePath>

Application token · `api.ebay.com`

Report suspected infringement with the appropriate reason code and item details.

```php
use Rat\eBaySDK\API\VeROAPIv2\ReportVeroViolations\ReportVeroViolations;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new ReportVeroViolations(
    payload: $payload, // array
);
$response = $client->execute($request);
```

## VeroReasonCode

### GetVeroReasonCode <DocsBadge path="https://developer.ebay.com/develop/api/sell/vero_public_apis/vero_reason_code/getVeroReasonCode" />

<ResourcePath method="GET">/commerce/vero/v2/vero_reason_code/{veroReasonCodeId}</ResourcePath>

Application token · `api.ebay.com`

Look up the description and marketplace for one reason code.

```php
use Rat\eBaySDK\API\VeROAPIv2\VeroReasonCode\GetVeroReasonCode;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetVeroReasonCode(
    veroReasonCodeId: $veroReasonCodeId, // string
);
$response = $client->execute($request);
```

### GetVeroReasonCodes <DocsBadge path="https://developer.ebay.com/develop/api/sell/vero_public_apis/vero_reason_code/getVeroReasonCodes" />

<ResourcePath method="GET">/commerce/vero/v2/vero_reason_code</ResourcePath>

Application token · `api.ebay.com`

List reason codes, optionally filtered by marketplace.

```php
use Rat\eBaySDK\API\VeROAPIv2\VeroReasonCode\GetVeroReasonCodes;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetVeroReasonCodes(
    marketplaceId: $marketplaceId, // ?string = null
);
$response = $client->execute($request);
```

## VeroReportItems

### GetVeroReportItems <DocsBadge path="https://developer.ebay.com/develop/api/sell/vero_public_apis/vero_report_items/getVeroReportItems" />

<ResourcePath method="GET">/commerce/vero/v2/vero_report_items</ResourcePath>

Application token · `api.ebay.com`

Search the items in submitted reports using filters and pagination.

```php
use Rat\eBaySDK\API\VeROAPIv2\VeroReportItems\GetVeroReportItems;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetVeroReportItems(
    filter: $filter, // ?string = null
    itemId: $itemId, // ?string = null
    limit: $limit, // ?int = null
    offset: $offset, // ?int = null
);
$response = $client->execute($request);
```

## VeroReport

### GetVeroReport <DocsBadge path="https://developer.ebay.com/develop/api/sell/vero_public_apis/vero_report/getVeroReport" />

<ResourcePath method="GET">/commerce/vero/v2/vero_report/{veroReportId}</ResourcePath>

Application token · `api.ebay.com`

Retrieve the report status and optionally include report details.

```php
use Rat\eBaySDK\API\VeROAPIv2\VeroReport\GetVeroReport;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetVeroReport(
    veroReportId: $veroReportId, // string
    includeReportDetails: $includeReportDetails, // ?bool = null
);
$response = $client->execute($request);
```
