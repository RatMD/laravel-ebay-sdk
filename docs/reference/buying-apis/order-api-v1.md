---
outline: deep
---

# Order API v1

<DocsBadge path="https://developer.ebay.com/develop/api/spec/order_api_v1.json" />

Use member checkout with an authorized buyer. For guest checkout use [Order API v2](/reference/buying-apis/order-api). Access to checkout operations requires eBay approval.

## CheckoutSession

### ApplyCoupon <DocsBadge path="https://developer.ebay.com/develop/api/buy/order_api_v1/checkout_session/applyCoupon" />

<ResourcePath method="POST">/buy/order/v1/checkout_session/{checkoutSessionId}/apply_coupon</ResourcePath>

User token · `apix.ebay.com`

Apply a redemption code to the member checkout session.

```php
use Rat\eBaySDK\API\OrderAPIv1\CheckoutSession\ApplyCoupon;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new ApplyCoupon(
    checkoutSessionId: $checkoutSessionId, // string
    marketplaceId: $marketplaceId, // string
    payload: $payload, // array
    endUserCtx: $endUserCtx, // ?string = null
);
$response = $client->execute($request);
```

### GetCheckoutSession <DocsBadge path="https://developer.ebay.com/develop/api/buy/order_api_v1/checkout_session/getCheckoutSession" />

<ResourcePath method="GET">/buy/order/v1/checkout_session/{checkoutSessionId}</ResourcePath>

User token · `apix.ebay.com`

Retrieve the current cart, costs and shipping options.

```php
use Rat\eBaySDK\API\OrderAPIv1\CheckoutSession\GetCheckoutSession;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetCheckoutSession(
    checkoutSessionId: $checkoutSessionId, // string
    marketplaceId: $marketplaceId, // string
    endUserCtx: $endUserCtx, // ?string = null
);
$response = $client->execute($request);
```

### InitiateCheckoutSession <DocsBadge path="https://developer.ebay.com/develop/api/buy/order_api_v1/checkout_session/initiateCheckoutSession" />

<ResourcePath method="POST">/buy/order/v1/checkout_session/initiate</ResourcePath>

User token · `apix.ebay.com`

Start a checkout session for an authenticated eBay member.

```php
use Rat\eBaySDK\API\OrderAPIv1\CheckoutSession\InitiateCheckoutSession;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new InitiateCheckoutSession(
    marketplaceId: $marketplaceId, // string
    payload: $payload, // array
    endUserCtx: $endUserCtx, // ?string = null
);
$response = $client->execute($request);
```

### PlaceOrder <DocsBadge path="https://developer.ebay.com/develop/api/buy/order_api_v1/checkout_session/placeOrder" />

<ResourcePath method="POST">/buy/order/v1/checkout_session/{checkoutSessionId}/place_order</ResourcePath>

User token · `apix.ebay.com`

Submit the order. Check the resulting purchase order before retrying a submission.

```php
use Rat\eBaySDK\API\OrderAPIv1\CheckoutSession\PlaceOrder;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new PlaceOrder(
    checkoutSessionId: $checkoutSessionId, // string
    marketplaceId: $marketplaceId, // string
    endUserCtx: $endUserCtx, // ?string = null
);
$response = $client->execute($request);
```

### RemoveCoupon <DocsBadge path="https://developer.ebay.com/develop/api/buy/order_api_v1/checkout_session/removeCoupon" />

<ResourcePath method="POST">/buy/order/v1/checkout_session/{checkoutSessionId}/remove_coupon</ResourcePath>

User token · `apix.ebay.com`

Remove a previously applied coupon.

```php
use Rat\eBaySDK\API\OrderAPIv1\CheckoutSession\RemoveCoupon;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new RemoveCoupon(
    checkoutSessionId: $checkoutSessionId, // string
    marketplaceId: $marketplaceId, // string
    payload: $payload, // array
    endUserCtx: $endUserCtx, // ?string = null
);
$response = $client->execute($request);
```

### UpdateAddonServicesStatus <DocsBadge path="https://developer.ebay.com/develop/api/buy/order_api_v1/checkout_session/updateAddonServicesStatus" />

<ResourcePath method="POST">/buy/order/v1/checkout_session/{checkoutSessionId}/update_add_on_services_status</ResourcePath>

User token · `apix.ebay.com`

Update selected add-on services.

```php
use Rat\eBaySDK\API\OrderAPIv1\CheckoutSession\UpdateAddonServicesStatus;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new UpdateAddonServicesStatus(
    checkoutSessionId: $checkoutSessionId, // string
    marketplaceId: $marketplaceId, // string
    payload: $payload, // array
    endUserCtx: $endUserCtx, // ?string = null
);
$response = $client->execute($request);
```

### UpdateQuantity <DocsBadge path="https://developer.ebay.com/develop/api/buy/order_api_v1/checkout_session/updateQuantity" />

<ResourcePath method="POST">/buy/order/v1/checkout_session/{checkoutSessionId}/update_quantity</ResourcePath>

User token · `apix.ebay.com`

Change the quantity of a checkout line item.

```php
use Rat\eBaySDK\API\OrderAPIv1\CheckoutSession\UpdateQuantity;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new UpdateQuantity(
    checkoutSessionId: $checkoutSessionId, // string
    marketplaceId: $marketplaceId, // string
    payload: $payload, // array
    endUserCtx: $endUserCtx, // ?string = null
);
$response = $client->execute($request);
```

### UpdateShippingAddress <DocsBadge path="https://developer.ebay.com/develop/api/buy/order_api_v1/checkout_session/updateShippingAddress" />

<ResourcePath method="POST">/buy/order/v1/checkout_session/{checkoutSessionId}/update_shipping_address</ResourcePath>

User token · `apix.ebay.com`

Set the shipping destination and review the recalculated totals.

```php
use Rat\eBaySDK\API\OrderAPIv1\CheckoutSession\UpdateShippingAddress;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new UpdateShippingAddress(
    checkoutSessionId: $checkoutSessionId, // string
    marketplaceId: $marketplaceId, // string
    payload: $payload, // array
    endUserCtx: $endUserCtx, // ?string = null
);
$response = $client->execute($request);
```

### UpdateShippingOption <DocsBadge path="https://developer.ebay.com/develop/api/buy/order_api_v1/checkout_session/updateShippingOption" />

<ResourcePath method="POST">/buy/order/v1/checkout_session/{checkoutSessionId}/update_shipping_option</ResourcePath>

User token · `apix.ebay.com`

Select an available delivery option.

```php
use Rat\eBaySDK\API\OrderAPIv1\CheckoutSession\UpdateShippingOption;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new UpdateShippingOption(
    checkoutSessionId: $checkoutSessionId, // string
    marketplaceId: $marketplaceId, // string
    payload: $payload, // array
    endUserCtx: $endUserCtx, // ?string = null
);
$response = $client->execute($request);
```

## PurchaseOrder

### GetPurchaseOrder <DocsBadge path="https://developer.ebay.com/develop/api/buy/order_api_v1/purchase_order/getPurchaseOrder" />

<ResourcePath method="GET">/buy/order/v1/purchase_order/{purchaseOrderId}</ResourcePath>

User token · `api.ebay.com`

Retrieve a completed purchase by its purchase order ID.

```php
use Rat\eBaySDK\API\OrderAPIv1\PurchaseOrder\GetPurchaseOrder;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetPurchaseOrder(
    purchaseOrderId: $purchaseOrderId, // string
);
$response = $client->execute($request);
```
