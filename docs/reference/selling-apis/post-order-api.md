---
outline: deep
---

# Post-Order API

<DocsBadge path="https://developer.ebay.com/develop/api/spec/post_order_api.json" />

Manage cancellations, cases, inquiries and returns. The client sends the user token using the IAF scheme. Pass a complete XML string for XML bodies and a PHP array for JSON bodies. See [retired operations](/reference/deprecations).

## Cancellation

### ApproveCancellation <DocsBadge path="https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1cancellation~1{cancelId}~1approve/post" />

<ResourcePath method="POST">/post-order/v2/cancellation/{cancelId}/approve</ResourcePath>

User token (IAF) · `api.ebay.com` · [EU/UK signing](/guide/configuration#http-message-signatures)

Approve an existing cancellation request.

```php
use Rat\eBaySDK\API\PostOrderAPI\Cancellation\ApproveCancellation;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new ApproveCancellation(
    cancelId: $cancelId, // string
    marketplaceId: $marketplaceId, // ?string = null
);
$response = $client->execute($request);
```

### CheckCancellationEligibility <DocsBadge path="https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1cancellation~1check_eligibility/post" />

<ResourcePath method="POST">/post-order/v2/cancellation/check_eligibility</ResourcePath>

User token (IAF) · `api.ebay.com`

Check whether an order can be cancelled before submitting a request.

```php
use Rat\eBaySDK\API\PostOrderAPI\Cancellation\CheckCancellationEligibility;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new CheckCancellationEligibility(
    payload: $payload, // string
    marketplaceId: $marketplaceId, // ?string = null
);
$response = $client->execute($request);
```

### CreateCancellationRequest <DocsBadge path="https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1cancellation/post" />

<ResourcePath method="POST">/post-order/v2/cancellation</ResourcePath>

User token (IAF) · `api.ebay.com` · [EU/UK signing](/guide/configuration#http-message-signatures)

Open a cancellation for an order.

```php
use Rat\eBaySDK\API\PostOrderAPI\Cancellation\CreateCancellationRequest;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new CreateCancellationRequest(
    payload: $payload, // string
    marketplaceId: $marketplaceId, // ?string = null
);
$response = $client->execute($request);
```

### GetCancellation <DocsBadge path="https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1cancellation~1%7BcancelId%7D/get" />

<ResourcePath method="GET">/post-order/v2/cancellation/{cancelId}</ResourcePath>

User token (IAF) · `api.ebay.com`

Read a cancellation and its current status.

```php
use Rat\eBaySDK\API\PostOrderAPI\Cancellation\GetCancellation;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetCancellation(
    cancelId: $cancelId, // string
    fieldgroups: $fieldgroups, // ?string = null
    marketplaceId: $marketplaceId, // ?string = null
);
$response = $client->execute($request);
```

### RejectCancellation <DocsBadge path="https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1cancellation~1{cancelId}~1reject/post" />

<ResourcePath method="POST">/post-order/v2/cancellation/{cancelId}/reject</ResourcePath>

User token (IAF) · `api.ebay.com`

Reject a cancellation with the relevant reason.

```php
use Rat\eBaySDK\API\PostOrderAPI\Cancellation\RejectCancellation;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new RejectCancellation(
    cancelId: $cancelId, // string
    payload: $payload, // string
    marketplaceId: $marketplaceId, // ?string = null
);
$response = $client->execute($request);
```

### SearchCancellations <DocsBadge path="https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1cancellation~1search/get" />

<ResourcePath method="GET">/post-order/v2/cancellation/search</ResourcePath>

User token (IAF) · `api.ebay.com`

Find cancellations by order, date range, role or status.

```php
use Rat\eBaySDK\API\PostOrderAPI\Cancellation\SearchCancellations;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new SearchCancellations(
    cancelId: $cancelId, // ?string = null
    creationDateRangeFrom: $creationDateRangeFrom, // ?string = null
    creationDateRangeTo: $creationDateRangeTo, // ?string = null
    itemId: $itemId, // ?string = null
    legacyOrderId: $legacyOrderId, // ?string = null
    limit: $limit, // ?string = null
    offset: $offset, // ?string = null
    role: $role, // ?string = null
    sort: $sort, // ?string = null
    transactionId: $transactionId, // ?string = null
    marketplaceId: $marketplaceId, // ?string = null
);
$response = $client->execute($request);
```

## CaseManagement

### AppealCaseDecision <DocsBadge path="https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1casemanagement~1{caseId}~1appeal/post" />

<ResourcePath method="POST">/post-order/v2/casemanagement/{caseId}/appeal</ResourcePath>

User token (IAF) · `api.ebay.com`

Submit an appeal for a case decision.

```php
use Rat\eBaySDK\API\PostOrderAPI\CaseManagement\AppealCaseDecision;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new AppealCaseDecision(
    caseId: $caseId, // string
    payload: $payload, // array
    marketplaceId: $marketplaceId, // ?string = null
);
$response = $client->execute($request);
```

### GetCase <DocsBadge path="https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1casemanagement~1%7BcaseId%7D/get" />

<ResourcePath method="GET">/post-order/v2/casemanagement/{caseId}</ResourcePath>

User token (IAF) · `api.ebay.com`

Read the case details and current resolution.

```php
use Rat\eBaySDK\API\PostOrderAPI\CaseManagement\GetCase;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetCase(
    caseId: $caseId, // string
    marketplaceId: $marketplaceId, // ?string = null
);
$response = $client->execute($request);
```

### SearchCases <DocsBadge path="https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1casemanagement~1search/get" />

<ResourcePath method="GET">/post-order/v2/casemanagement/search</ResourcePath>

User token (IAF) · `api.ebay.com`

Search cases using date, status and order filters.

```php
use Rat\eBaySDK\API\PostOrderAPI\CaseManagement\SearchCases;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new SearchCases(
    caseCreationDateRangeFrom: $caseCreationDateRangeFrom, // ?string = null
    caseCreationDateRangeTo: $caseCreationDateRangeTo, // ?string = null
    caseStatusFilter: $caseStatusFilter, // ?string = null
    fieldgroups: $fieldgroups, // ?string = null
    itemId: $itemId, // ?string = null
    limit: $limit, // ?string = null
    offset: $offset, // ?string = null
    orderId: $orderId, // ?string = null
    returnId: $returnId, // ?string = null
    sort: $sort, // ?string = null
    transactionId: $transactionId, // ?string = null
    marketplaceId: $marketplaceId, // ?string = null
);
$response = $client->execute($request);
```

## Inquiry

### EscalateInquiry <DocsBadge path="https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1inquiry~1{inquiryId}~1escalate/post" />

<ResourcePath method="POST">/post-order/v2/inquiry/{inquiryId}/escalate</ResourcePath>

User token (IAF) · `api.ebay.com`

Escalate an unresolved inquiry to eBay.

```php
use Rat\eBaySDK\API\PostOrderAPI\Inquiry\EscalateInquiry;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new EscalateInquiry(
    inquiryId: $inquiryId, // string
    payload: $payload, // array
    marketplaceId: $marketplaceId, // ?string = null
);
$response = $client->execute($request);
```

### GetInquiry <DocsBadge path="https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1inquiry~1%7BinquiryId%7D/get" />

<ResourcePath method="GET">/post-order/v2/inquiry/{inquiryId}</ResourcePath>

User token (IAF) · `api.ebay.com`

Read the inquiry and its status.

```php
use Rat\eBaySDK\API\PostOrderAPI\Inquiry\GetInquiry;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetInquiry(
    inquiryId: $inquiryId, // string
    marketplaceId: $marketplaceId, // ?string = null
);
$response = $client->execute($request);
```

### IssueInquiryRefund <DocsBadge path="https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1inquiry~1{inquiryId}~1issue_refund/post" />

<ResourcePath method="POST">/post-order/v2/inquiry/{inquiryId}/issue_refund</ResourcePath>

User token (IAF) · `api.ebay.com` · [EU/UK signing](/guide/configuration#http-message-signatures)

Issue a refund for an inquiry. Check the status before repeating a request.

```php
use Rat\eBaySDK\API\PostOrderAPI\Inquiry\IssueInquiryRefund;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new IssueInquiryRefund(
    inquiryId: $inquiryId, // string
    payload: $payload, // array
    marketplaceId: $marketplaceId, // ?string = null
);
$response = $client->execute($request);
```

### ProvideInquiryShipmentInfo <DocsBadge path="https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1inquiry~1{inquiryId}~1provide_shipment_info/post" />

<ResourcePath method="POST">/post-order/v2/inquiry/{inquiryId}/provide_shipment_info</ResourcePath>

User token (IAF) · `api.ebay.com`

Provide shipment details for an inquiry.

```php
use Rat\eBaySDK\API\PostOrderAPI\Inquiry\ProvideInquiryShipmentInfo;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new ProvideInquiryShipmentInfo(
    inquiryId: $inquiryId, // string
    payload: $payload, // array
    marketplaceId: $marketplaceId, // ?string = null
);
$response = $client->execute($request);
```

### SearchInquiries <DocsBadge path="https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1inquiry~1search/get" />

<ResourcePath method="GET">/post-order/v2/inquiry/search</ResourcePath>

User token (IAF) · `api.ebay.com`

Find inquiries by order, creation date or status.

```php
use Rat\eBaySDK\API\PostOrderAPI\Inquiry\SearchInquiries;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new SearchInquiries(
    fieldgroups: $fieldgroups, // ?string = null
    inquiryCreationDateRangeFrom: $inquiryCreationDateRangeFrom, // ?string = null
    inquiryCreationDateRangeTo: $inquiryCreationDateRangeTo, // ?string = null
    inquiryStatus: $inquiryStatus, // ?string = null
    itemId: $itemId, // ?string = null
    limit: $limit, // ?string = null
    offset: $offset, // ?string = null
    orderId: $orderId, // ?string = null
    sort: $sort, // ?string = null
    transactionId: $transactionId, // ?string = null
    marketplaceId: $marketplaceId, // ?string = null
);
$response = $client->execute($request);
```

### SendInquiryMessage <DocsBadge path="https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1inquiry~1{inquiryId}~1send_message/post" />

<ResourcePath method="POST">/post-order/v2/inquiry/{inquiryId}/send_message</ResourcePath>

User token (IAF) · `api.ebay.com`

Send a message about an existing inquiry.

```php
use Rat\eBaySDK\API\PostOrderAPI\Inquiry\SendInquiryMessage;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new SendInquiryMessage(
    inquiryId: $inquiryId, // string
    payload: $payload, // array
    marketplaceId: $marketplaceId, // ?string = null
);
$response = $client->execute($request);
```

## Return

### AddShippingLabelInfo <DocsBadge path="https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1return~1{returnId}~1add_shipping_label/post" />

<ResourcePath method="POST">/post-order/v2/return/{returnId}/add_shipping_label</ResourcePath>

User token (IAF) · `api.ebay.com`

Associate label information with a return shipment.

```php
use Rat\eBaySDK\API\PostOrderAPI\Return\AddShippingLabelInfo;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new AddShippingLabelInfo(
    returnId: $returnId, // string
    payload: $payload, // array
    marketplaceId: $marketplaceId, // ?string = null
);
$response = $client->execute($request);
```

### CreateReturnRequest <DocsBadge path="https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1return/post" />

<ResourcePath method="POST">/post-order/v2/return</ResourcePath>

User token (IAF) · `api.ebay.com`

Open a return for an order line item.

```php
use Rat\eBaySDK\API\PostOrderAPI\Return\CreateReturnRequest;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new CreateReturnRequest(
    payload: $payload, // array
    fieldgroups: $fieldgroups, // ?string = null
    marketplaceId: $marketplaceId, // ?string = null
);
$response = $client->execute($request);
```

### EscalateReturn <DocsBadge path="https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1return~1{returnId}~1escalate/post" />

<ResourcePath method="POST">/post-order/v2/return/{returnId}/escalate</ResourcePath>

User token (IAF) · `api.ebay.com`

Ask eBay to review a return.

```php
use Rat\eBaySDK\API\PostOrderAPI\Return\EscalateReturn;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new EscalateReturn(
    returnId: $returnId, // string
    payload: $payload, // array
    marketplaceId: $marketplaceId, // ?string = null
);
$response = $client->execute($request);
```

### GetReturn <DocsBadge path="https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1return~1%7BreturnId%7D/get" />

<ResourcePath method="GET">/post-order/v2/return/{returnId}</ResourcePath>

User token (IAF) · `api.ebay.com`

Read a return and its current state.

```php
use Rat\eBaySDK\API\PostOrderAPI\Return\GetReturn;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetReturn(
    returnId: $returnId, // string
    fieldgroups: $fieldgroups, // ?string = null
    marketplaceId: $marketplaceId, // ?string = null
);
$response = $client->execute($request);
```

### GetReturnFiles <DocsBadge path="https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1return~1{returnId}~1files/get" />

<ResourcePath method="GET">/post-order/v2/return/{returnId}/files</ResourcePath>

User token (IAF) · `api.ebay.com`

List the files associated with a return.

```php
use Rat\eBaySDK\API\PostOrderAPI\Return\GetReturnFiles;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetReturnFiles(
    returnId: $returnId, // string
    marketplaceId: $marketplaceId, // ?string = null
);
$response = $client->execute($request);
```

### GetReturnPreferences <DocsBadge path="https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1return~1preference/get" />

<ResourcePath method="GET">/post-order/v2/return/preference</ResourcePath>

User token (IAF) · `api.ebay.com`

Read the seller's return authorization preferences.

```php
use Rat\eBaySDK\API\PostOrderAPI\Return\GetReturnPreferences;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetReturnPreferences(
    marketplaceId: $marketplaceId, // ?string = null
);
$response = $client->execute($request);
```

### GetShipmentTrackingInfo <DocsBadge path="https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1return~1{returnId}~1tracking/get" />

<ResourcePath method="GET">/post-order/v2/return/{returnId}/tracking</ResourcePath>

User token (IAF) · `api.ebay.com`

Retrieve tracking details for the return shipment.

```php
use Rat\eBaySDK\API\PostOrderAPI\Return\GetShipmentTrackingInfo;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetShipmentTrackingInfo(
    returnId: $returnId, // string
    carrierUsed: $carrierUsed, // ?string = null
    trackingNumber: $trackingNumber, // ?string = null
    marketplaceId: $marketplaceId, // ?string = null
);
$response = $client->execute($request);
```

### IssueReturnRefund <DocsBadge path="https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1return~1{returnId}~1issue_refund/post" />

<ResourcePath method="POST">/post-order/v2/return/{returnId}/issue_refund</ResourcePath>

User token (IAF) · `api.ebay.com` · [EU/UK signing](/guide/configuration#http-message-signatures)

Issue a refund for a return. Check the return state before retrying.

```php
use Rat\eBaySDK\API\PostOrderAPI\Return\IssueReturnRefund;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new IssueReturnRefund(
    returnId: $returnId, // string
    payload: $payload, // array
    marketplaceId: $marketplaceId, // ?string = null
);
$response = $client->execute($request);
```

### MarkItemReceived <DocsBadge path="https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1return~1{returnId}~1mark_as_received/post" />

<ResourcePath method="POST">/post-order/v2/return/{returnId}/mark_as_received</ResourcePath>

User token (IAF) · `api.ebay.com`

Record receipt of the returned item.

```php
use Rat\eBaySDK\API\PostOrderAPI\Return\MarkItemReceived;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new MarkItemReceived(
    returnId: $returnId, // string
    payload: $payload, // array
    marketplaceId: $marketplaceId, // ?string = null
);
$response = $client->execute($request);
```

### ProcessReturnRequest <DocsBadge path="https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1return~1{returnId}~1decide/post" />

<ResourcePath method="POST">/post-order/v2/return/{returnId}/decide</ResourcePath>

User token (IAF) · `api.ebay.com` · [EU/UK signing](/guide/configuration#http-message-signatures)

Submit a decision on an open return.

```php
use Rat\eBaySDK\API\PostOrderAPI\Return\ProcessReturnRequest;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new ProcessReturnRequest(
    returnId: $returnId, // string
    payload: $payload, // array
    marketplaceId: $marketplaceId, // ?string = null
);
$response = $client->execute($request);
```

### SearchReturns <DocsBadge path="https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1return~1search/get" />

<ResourcePath method="GET">/post-order/v2/return/search</ResourcePath>

User token (IAF) · `api.ebay.com`

Find returns by seller or buyer role, date range and return state.

```php
use Rat\eBaySDK\API\PostOrderAPI\Return\SearchReturns;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new SearchReturns(
    creationDateRangeFrom: $creationDateRangeFrom, // ?string = null
    creationDateRangeTo: $creationDateRangeTo, // ?string = null
    itemId: $itemId, // ?string = null
    limit: $limit, // ?string = null
    offset: $offset, // ?string = null
    orderId: $orderId, // ?string = null
    returnId: $returnId, // ?string = null
    returnState: $returnState, // ?string = null
    role: $role, // ?string = null
    sort: $sort, // ?string = null
    states: $states, // ?string = null
    transactionId: $transactionId, // ?string = null
    marketplaceId: $marketplaceId, // ?string = null
);
$response = $client->execute($request);
```

### SendReturnMessage <DocsBadge path="https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1return~1{returnId}~1send_message/post" />

<ResourcePath method="POST">/post-order/v2/return/{returnId}/send_message</ResourcePath>

User token (IAF) · `api.ebay.com`

Send a message about the return.

```php
use Rat\eBaySDK\API\PostOrderAPI\Return\SendReturnMessage;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new SendReturnMessage(
    returnId: $returnId, // string
    payload: $payload, // array
    marketplaceId: $marketplaceId, // ?string = null
);
$response = $client->execute($request);
```

### SetReturnPreferences <DocsBadge path="https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1return~1preference/post" />

<ResourcePath method="POST">/post-order/v2/return/preference</ResourcePath>

User token (IAF) · `api.ebay.com`

Update the seller's return merchandise authorization requirements.

```php
use Rat\eBaySDK\API\PostOrderAPI\Return\SetReturnPreferences;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new SetReturnPreferences(
    payload: $payload, // string
    marketplaceId: $marketplaceId, // ?string = null
);
$response = $client->execute($request);
```

### UploadReturnFile <DocsBadge path="https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1return~1{returnId}~1file~1upload/post" />

<ResourcePath method="POST">/post-order/v2/return/{returnId}/file/upload</ResourcePath>

User token (IAF) · `api.ebay.com`

Upload supporting file data in a JSON payload.

```php
use Rat\eBaySDK\API\PostOrderAPI\Return\UploadReturnFile;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new UploadReturnFile(
    returnId: $returnId, // string
    payload: $payload, // array
    marketplaceId: $marketplaceId, // ?string = null
);
$response = $client->execute($request);
```
