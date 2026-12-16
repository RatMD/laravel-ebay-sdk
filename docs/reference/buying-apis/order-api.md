---
outline: deep
---
# Order API

<Badge type="warning" style="margin-left:0.75rem;">v2.1.4</Badge> <DocsBadge path="buy/order/static/overview.html" />

> [!NOTE]
> This is the v2 version of the Order API which supports guest checkout payment flows. If you need
> to support member checkout payment flows, please use the v1_beta version of the Order API.

The Order API is part of the eBay Buy APIs. It is used to purchase items and track the purchase
orders. The Order API supports the complete guest checkout process. Use the Order API with the other
Buy APIs to create a buying application that lets guest users buy from eBay sellers without visiting
the eBay site. The Buy APIs provide the ability to purchase eBay items from your app or website.

> [!NOTE]
> This is a [Limited Release](https://developer.ebay.com/api-docs/static/versioning.html#limited)
> API available only to select developers approved by business units.

## GuestCheckoutSession

### ApplyGuestCoupon <DocsBadge path="https://developer.ebay.com/api-docs/buy/order/resources/guest_checkout_session/methods/applyGuestCoupon" />

<ResourcePath method="POST">/buy/order/v2/guest_checkout_session/{checkoutSessionId}/apply_coupon</ResourcePath>

Application token · `apix.ebay.com`

This method adds a coupon to an eBay guest checkout session and applies it to all the eligible items
in the order.

The checkoutSessionId is passed in as a URI parameter and is required. The redemption code of the
coupon is in the payload and is also required.

```php
use Rat\eBaySDK\API\OrderAPI\GuestCheckoutSession\ApplyGuestCoupon;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new ApplyGuestCoupon(
    marketplaceId: $marketplaceId, // string
    checkoutSessionId: $checkoutSessionId, // string
    redemptionCode: $redemptionCode, // string
    endUserCtx: $endUserCtx, // ?string = null
);
$response = $client->execute($request);
```

### GetGuestCheckoutSession <DocsBadge path="https://developer.ebay.com/api-docs/buy/order/resources/guest_checkout_session/methods/getGuestCheckoutSession" />

<ResourcePath method="GET">/buy/order/v2/guest_checkout_session/{checkoutSessionId}</ResourcePath>

Application token · `apix.ebay.com`

This method returns the details of the specified guest checkout session. The checkoutSessionId is
passed in as a URI parameter and is required. This method has no request payload.

```php
use Rat\eBaySDK\API\OrderAPI\GuestCheckoutSession\GetGuestCheckoutSession;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetGuestCheckoutSession(
    marketplaceId: $marketplaceId, // string
    checkoutSessionId: $checkoutSessionId, // string
    endUserCtx: $endUserCtx, // ?string = null
);
$response = $client->execute($request);
```

### InitiateGuestCheckoutSession <DocsBadge path="https://developer.ebay.com/api-docs/buy/order/resources/guest_checkout_session/methods/initiateGuestCheckoutSession" />

<ResourcePath method="POST">/buy/order/v2/guest_checkout_session/initiate</ResourcePath>

Application token · `apix.ebay.com`

This method creates an eBay guest checkout session, which is the first step in performing a
checkout. The method returns a checkoutSessionId that you use as a URI parameter in subsequent guest
checkout methods.

```php
use Rat\eBaySDK\API\OrderAPI\GuestCheckoutSession\InitiateGuestCheckoutSession;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new InitiateGuestCheckoutSession(
    marketplaceId: $marketplaceId, // string
    endUserCtx: $endUserCtx, // ?string = null
    payload: $payload, // ?array = null
);
$response = $client->execute($request);
```

### RemoveGuestCoupon <DocsBadge path="https://developer.ebay.com/api-docs/buy/order/resources/guest_checkout_session/methods/removeGuestCoupon" />

<ResourcePath method="POST">/buy/order/v2/guest_checkout_session/{checkoutSessionId}/remove_coupon</ResourcePath>

Application token · `apix.ebay.com`

This method removes a coupon from an eBay guest checkout session. The checkoutSessionId is passed in
as a URI parameter and is required. The redemption code of the coupon is specified in the payload
and is also required.

```php
use Rat\eBaySDK\API\OrderAPI\GuestCheckoutSession\RemoveGuestCoupon;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new RemoveGuestCoupon(
    marketplaceId: $marketplaceId, // string
    checkoutSessionId: $checkoutSessionId, // string
    redemptionCode: $redemptionCode, // string
    endUserCtx: $endUserCtx, // ?string = null
);
$response = $client->execute($request);
```

### UpdateGuestQuantity <DocsBadge path="https://developer.ebay.com/api-docs/buy/order/resources/guest_checkout_session/methods/updateGuestQuantity" />

<ResourcePath method="POST">/buy/order/v2/guest_checkout_session/{checkoutSessionId}/update_quantity</ResourcePath>

Application token · `apix.ebay.com`

This method changes the quantity of the specified line item in an eBay guest checkout session.

```php
use Rat\eBaySDK\API\OrderAPI\GuestCheckoutSession\UpdateGuestQuantity;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new UpdateGuestQuantity(
    marketplaceId: $marketplaceId, // string
    checkoutSessionId: $checkoutSessionId, // string
    payload: $payload, // array
    endUserCtx: $endUserCtx, // ?string = null
);
$response = $client->execute($request);
```

### UpdateGuestShippingAddress <DocsBadge path="https://developer.ebay.com/api-docs/buy/order/resources/guest_checkout_session/methods/updateGuestShippingAddress" />

<ResourcePath method="POST">/buy/order/v2/guest_checkout_session/{checkoutSessionId}/update_shipping_address</ResourcePath>

Application token · `apix.ebay.com`

This method changes the shipping address for the order in an eBay guest checkout session. All the
line items in an order must be shipped to the same address, but the shipping method can be specific
to the line item.

```php
use Rat\eBaySDK\API\OrderAPI\GuestCheckoutSession\UpdateGuestShippingAddress;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new UpdateGuestShippingAddress(
    marketplaceId: $marketplaceId, // string
    checkoutSessionId: $checkoutSessionId, // string
    payload: $payload, // array
    endUserCtx: $endUserCtx, // ?string = null
);
$response = $client->execute($request);
```

### UpdateGuestShippingOption <DocsBadge path="https://developer.ebay.com/api-docs/buy/order/resources/guest_checkout_session/methods/updateGuestShippingOption" />

<ResourcePath method="POST">/buy/order/v2/guest_checkout_session/{checkoutSessionId}/update_shipping_option</ResourcePath>

Application token · `apix.ebay.com`

This method changes the shipping method for the specified line item in an eBay guest checkout
session. The shipping option can be set for each line item. This gives the shopper the ability
choose the cost of shipping for each line item.

```php
use Rat\eBaySDK\API\OrderAPI\GuestCheckoutSession\UpdateGuestShippingOption;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new UpdateGuestShippingOption(
    marketplaceId: $marketplaceId, // string
    checkoutSessionId: $checkoutSessionId, // string
    payload: $payload, // array
    endUserCtx: $endUserCtx, // ?string = null
);
$response = $client->execute($request);
```

## GetGuestPurchaseOrder

### GetGuestPurchaseOrder <DocsBadge path="https://developer.ebay.com/api-docs/buy/order/resources/guest_purchase_order/methods/getGuestPurchaseOrder" />

<ResourcePath method="GET">/buy/order/v2/guest_purchase_order/{purchaseOrderId}</ResourcePath>

Application token · `api.ebay.com`

This method retrieves the details about a specific guest purchase order. It returns the line items,
including purchase order status, dates created and modified, item quantity and listing data, payment
and shipping information, and prices, taxes, discounts and credits.

The purchaseOrderId is passed in as a URI parameter and is required.

```php
use Rat\eBaySDK\API\OrderAPI\GuestPurchaseOrder\GetGuestPurchaseOrder;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetGuestPurchaseOrder(
    marketplaceId: $marketplaceId, // string
    purchaseOrderId: $purchaseOrderId, // string
    endUserCtx: $endUserCtx, // ?string = null
);
$response = $client->execute($request);
```
