---
outline: deep
---

# Getting Started

> [!IMPORTANT]
> **0.3.0 Beta** · Review the [upgrade guide](/guide/upgrade) and
> [retirement dates](/reference/deprecations). Availability depends on your eBay account,
> marketplace and sandbox access.

A Laravel SDK for integrating with eBay APIs, featuring OAuth authentication, webhook notifications,
event handling, and practical utilities for common workflows. The SDK supports both Modern REST APIs
and Traditional (XML/SOAP) eBay APIs and is designed to evolve alongside eBay’s platform.

## Requirements

- PHP ≥ 8.2
- Laravel ≥ 11 | ≥ 12 | ≥ 13

> [!TIP]
> We strongly recommend a task-scheduling enabled and queue-based Laravel setup to handle
> performance-intensive processes and, most importantly, to process eBay webhook notifications
> in a compliant and reliable manner (See [Configuration](/guide/configuration#webhook-configuration)).

## Installation

Install the package via composer:

```sh
composer require rat.md/laravel-ebay-sdk
```

Publish the configuration file with:

```sh
php artisan vendor:publish --tag="ebay-sdk-config"
```

## Basic Usage

Configure your [application credentials](/guide/configuration). The inventory example below
uses the seller's refresh token. Application-only requests use client credentials automatically.

```php
use Rat\eBaySDK\API\InventoryAPI\InventoryItem\GetInventoryItem;
use Rat\eBaySDK\Client;

$client = new Client(); // or app(Client::class)
$client->setRefreshToken($refreshToken);
$response = $client->execute(new GetInventoryItem('MyCustomSKU'));
```

## Extend via ServiceProvider

For single-account applications it is recommended to extend the `Client` binding and inject the
persisted refresh token at container resolution time. This keeps the SDK usage clean while
centralizing authentication state.

```php
namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\ServiceProvider;
use Rat\eBaySDK\Client;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->extend(Client::class, function (Client $client) {
            $token = Setting::getOption('ebay_refresh_token');
            if (!empty($token)) {
                $client->setRefreshToken($token);
            }
            return $client;
        });
    }
}
```

## Custom Client (Multi-Tenant / Multi-User)

For multi-tenant or multi-user scenarios you can explicitly create and pass your own `Environment`
and even `Authentication`-implementing instances. This allows full control over credentials, scopes,
locale, caching behavior, and traditional API settings per client instance.

```php
use Rat\eBaySDK\API\InventoryAPI\InventoryItem\GetInventoryItem;
use Rat\eBaySDK\Client;
use Rat\eBaySDK\Environment;
use Rat\eBaySDK\Authentication\OAuthAuthentication;

$env = new Environment(
    clientId: $clientId,
    clientSecret: $clientSecret,
    redirectUri: $redirectUri,
    devId: $devId,
    environment: $environment,
    authorizationScopes: $authorizationScopes,
    credentialScopes: $credentialScopes,
    debug: $debug,
    caching: $caching,
    locale: $locale,
    compatibilityLevel: $compatibilityLevel,
    siteId: $siteId,
    signatureKey: $publicKeyAsJwe,
    privateKey: $privateKey,
);

// Defining OAuthAuthentication explicitly this way is optional, as the Client
// will create a default instance automatically, based on the passed environment,
// when none is provided.
//
// However, you may supply your own Authentication implementation if you need
// custom behavior, as long as it implements Rat\eBaySDK\Contracts\Authentication.
$auth = new OAuthAuthentication($env);

$client = new Client(environment: $env, auth: $auth);

$client->setRefreshToken($refreshToken);

$response = $client->execute(new GetInventoryItem('MyCustomSKU'));
```
