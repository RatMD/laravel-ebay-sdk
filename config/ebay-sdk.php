<?php declare(strict_types=1);

return [
    /*
     |--------------------------------------------------------------------------
     | eBay HTTP Message Signatures
     |--------------------------------------------------------------------------
     |
     | Set both keys for requests that require signing for EU or UK sellers.
     | Use the key pair from the eBay Key Management API for this environment.
     |
     | - key: Public key as JWE.
     | - private_key: Matching private key in base64 PKCS#8 or PEM format.
     |
     */
    'signing' => [
        'key' => env('EBAY_SIGNATURE_KEY'),
        'private_key' => env('EBAY_PRIVATE_KEY'),
    ],

    /*
     |--------------------------------------------------------------------------
     | eBay OAuth / API Credentials
     |--------------------------------------------------------------------------
     |
     | - client_id: eBay application ID (App ID).
     | - client_secret: Application secret (Cert ID).
     | - redirect_uri: Redirect URL name (RuName) registered with eBay.
     | - dev_id: Developer ID for legacy Trading API authentication.
     | - environment: Use 'sandbox' or 'production'.
     |
     */
    'credentials' => [
        'client_id' => env('EBAY_CLIENT_ID', null),
        'client_secret' => env('EBAY_CLIENT_SECRET', null),
        'redirect_uri' => env('EBAY_REDIRECT_URI', null),
        'dev_id' => env('EBAY_DEV_ID', null),
        'environment' => env('EBAY_API_ENVIRONMENT', 'sandbox'),
    ],

    /*
     |--------------------------------------------------------------------------
     | eBay Client / Authentication Settings
     |--------------------------------------------------------------------------
     |
     | - caching: Cache user and application access tokens.
     | - debug: Include response bodies in OAuth exceptions.
     | - locale: Default language for request and response headers.
     |
     */
    'options' => [
        'caching' => (bool) env('EBAY_CACHING', true),
        'debug' => (bool) env('EBAY_DEBUG', false),
        'locale' => env('EBAY_LOCALE', 'en-US'),
    ],

    /*
     |--------------------------------------------------------------------------
     | Trading API Defaults
     |--------------------------------------------------------------------------
     |
     | Individual requests can override these XML settings.
     |
     | - compatibility_level: Trading API schema version.
     | - error_language: Locale for eBay error messages.
     | - error_handling: How eBay handles partial failures.
     | - site_id: Numeric eBay site ID.
     | - warning_level: Level of detail in eBay warnings.
     |
     */
    'traditional' => [
        'compatibility_level' => env('EBAY_COMPATIBILITY_LEVEL', '1489'),
        'error_language' => str_replace('-', '_', env('EBAY_LOCALE', 'en_US')),
        'error_handling' => 'BestEffort',
        'site_id' => env('EBAY_SITE_ID', 0),
        'warning_level' => 'Low'
    ],

    'oauth' => [
        /*
         |----------------------------------------------------------------------
         | OAuth Routes
         |----------------------------------------------------------------------
         |
         | Register the built-in OAuth routes. Leave disabled for custom routes.
         |
         */
        'routes' => false,

        /*
         |----------------------------------------------------------------------
         | OAuth Middleware
         |----------------------------------------------------------------------
         |
         | Middleware applied to the built-in OAuth routes.
         |
         */
        'middleware' => [
            'web',
            'auth',
            'throttle:30,1',
            //'can:request_token',
        ]
    ],

    'marketplace_deletion' => [
        /*
         |----------------------------------------------------------------------
         | Marketplace Account Deletion Routes
         |----------------------------------------------------------------------
         |
         | Register the endpoint for account deletion and closure notifications.
         |
         */
        'routes' => false,

        /*
         |----------------------------------------------------------------------
         | Marketplace Account Deletion Middleware
         |----------------------------------------------------------------------
         |
         | Middleware applied to the built-in account deletion endpoint.
         |
         */
        'middleware' => [ ],

        /*
         |----------------------------------------------------------------------
         | Marketplace Deletion Verification Token
         |----------------------------------------------------------------------
         |
         | Shared token used to verify the endpoint during eBay setup.
         |
         */
        'token' => env('EBAY_MARKETPLACE_DELETION_VERIFICATION_TOKEN', null),

        /*
         |----------------------------------------------------------------------
         | Marketplace Deletion Endpoint URL
         |----------------------------------------------------------------------
         |
         | Use the exact public URL registered with eBay. If unset, the SDK
         | generates the URL from the ebay-sdk.marketplace.deletion route.
         |
         */
        'endpoint' => env('EBAY_MARKETPLACE_DELETION_ENDPOINT', null),

        /*
         |----------------------------------------------------------------------
         | Public Key Cache TTL
         |----------------------------------------------------------------------
         |
         | Cache duration in seconds for notification verification keys.
         |
         */
        'public_key_cache_ttl' => 3600,
    ],

    'webhook' => [
        /*
         |----------------------------------------------------------------------
         | Webhook Route
         |----------------------------------------------------------------------
         |
         | Register the built-in endpoint for eBay notifications.
         |
         */
        'routes' => false,

        /*
         |----------------------------------------------------------------------
         | Webhook Token
         |----------------------------------------------------------------------
         |
         | Shared secret in the webhook URL. Leave empty to skip token checks.
         |
         */
        'token' => env('EBAY_WEBHOOK_TOKEN', ''),

        /*
         |----------------------------------------------------------------------
         | Asynchronous Processing
         |----------------------------------------------------------------------
         |
         | Queue incoming notifications for background processing.
         |
         */
        'async' => false,

        /*
         |----------------------------------------------------------------------
         | Queue Name
         |----------------------------------------------------------------------
         |
         | Queue for asynchronous webhook jobs.
         |
         */
        'queue' => 'default',
    ],

    /*
     |--------------------------------------------------------------------------
     | Authorization Code Grant Scopes (User Token)
     |--------------------------------------------------------------------------
     |
     | Scopes requested when a user authorizes your application.
     | Enable only the permissions your application needs.
     |
     | api_scope
     |     -> View public data from eBay.
     | api_scope/commerce.feedback
     |     -> Read and manage feedback.
     | api_scope/commerce.identity.readonly
     |     -> View basic account details.
     | api_scope/commerce.message
     |     -> Access eBay messages.
     | api_scope/commerce.notification.subscription
     |     -> View and manage your event notification subscriptions.
     | api_scope/commerce.notification.subscription.readonly
     |     -> View your event notification subscriptions.
     | api_scope/commerce.shipping
     |     -> View and manage shipping information.
     | api_scope/commerce.vero
     |     -> Access the Verified Rights Owner (VeRO) program.
     | api_scope/sell.account
     |     -> View and manage your account settings.
     | api_scope/sell.account.readonly
     |     -> View your account settings.
     | api_scope/sell.analytics.readonly
     |     -> View your selling analytics data, such as performance reports.
     | api_scope/sell.finances
     |     -> View payment and order details and initiate refunds.
     | api_scope/sell.fulfillment
     |     -> View and manage your order fulfillments.
     | api_scope/sell.fulfillment.readonly
     |     -> View your order fulfillments.
     | api_scope/sell.inventory
     |     -> View and manage your inventory and offers.
     | api_scope/sell.inventory.mapping
     |     -> Manage inventory listing mappings.
     | api_scope/sell.inventory.readonly
     |     -> View your inventory and offers.
     | api_scope/sell.marketing
     |     -> View and manage campaigns and promotions.
     | api_scope/sell.marketing.readonly
     |     -> View campaigns and promotions.
     | api_scope/sell.payment.dispute
     |     -> View and manage payment disputes.
     | api_scope/sell.reputation
     |     -> View and manage your reputation data, such as feedback.
     | api_scope/sell.reputation.readonly
     |     -> View your reputation data, such as feedback.
     | api_scope/sell.stores
     |     -> View and manage eBay stores.
     | api_scope/sell.stores.readonly
     |     -> View eBay stores.
     | scope/sell.edelivery
     |     -> Access eDelivery International Shipping.
     |
     */
    'authorization_scopes' => [
        'https://api.ebay.com/oauth/api_scope',
        //'https://api.ebay.com/oauth/api_scope/commerce.feedback',
        //'https://api.ebay.com/oauth/api_scope/commerce.identity.readonly',
        //'https://api.ebay.com/oauth/api_scope/commerce.message',
        //'https://api.ebay.com/oauth/api_scope/commerce.notification.subscription',
        //'https://api.ebay.com/oauth/api_scope/commerce.notification.subscription.readonly',
        //'https://api.ebay.com/oauth/api_scope/commerce.shipping',
        //'https://api.ebay.com/oauth/api_scope/commerce.vero',
        'https://api.ebay.com/oauth/api_scope/sell.account',
        //'https://api.ebay.com/oauth/api_scope/sell.account.readonly',
        //'https://api.ebay.com/oauth/api_scope/sell.analytics.readonly',
        //'https://api.ebay.com/oauth/api_scope/sell.finances',
        //'https://api.ebay.com/oauth/api_scope/sell.fulfillment',
        //'https://api.ebay.com/oauth/api_scope/sell.fulfillment.readonly',
        'https://api.ebay.com/oauth/api_scope/sell.inventory',
        //'https://api.ebay.com/oauth/api_scope/sell.inventory.mapping',
        //'https://api.ebay.com/oauth/api_scope/sell.inventory.readonly',
        //'https://api.ebay.com/oauth/api_scope/sell.marketing',
        //'https://api.ebay.com/oauth/api_scope/sell.marketing.readonly',
        //'https://api.ebay.com/oauth/api_scope/sell.payment.dispute',
        //'https://api.ebay.com/oauth/api_scope/sell.reputation',
        //'https://api.ebay.com/oauth/api_scope/sell.reputation.readonly',
        //'https://api.ebay.com/oauth/api_scope/sell.stores',
        //'https://api.ebay.com/oauth/api_scope/sell.stores.readonly',
        //'https://api.ebay.com/oauth/scope/sell.edelivery',
    ],

    /*
     |--------------------------------------------------------------------------
     | Client Credentials Grant Scopes (Application Token)
     |--------------------------------------------------------------------------
     |
     | Default scopes for application tokens without a signed-in user.
     | Some requests select a resource-specific scope automatically.
     |
     | api_scope
     |     -> View public data from eBay.
     | api_scope/commerce.feedback.readonly
     |     -> View feedback.
     |
     */
    'credential_scopes' => [
        'https://api.ebay.com/oauth/api_scope',
        //'https://api.ebay.com/oauth/api_scope/commerce.feedback.readonly',
    ],
];
