# AuthenticationType

`Rat\eBaySDK\Enums\AuthenticationType::forRequest()` resolves the scheme locally.
The string values also work with `from()`, `tryFrom()` and JSON serialization.

| Case | Value | Authentication |
| --- | --- | --- |
| `USER` | `user` | OAuth bearer token obtained for the authorized user |
| `APPLICATION` | `application` | OAuth client credentials, with an operation-specific scope where required |
| `NONE` | `none` | No OAuth header. Client registration uses mutual TLS. |
| `TRADING` | `trading` | User token in `X-EBAY-API-IAF-TOKEN` |
| `LEGACY` | `legacy` | Legacy credentials for `GetSessionID`, `FetchToken`, `GetTokenStatus` and `RevokeToken` |
| `POST_ORDER` | `post_order` | User token in `Authorization` with the `IAF` scheme |

```php
use Rat\eBaySDK\API\NotificationAPI\Subscription\GetSubscriptions;
use Rat\eBaySDK\Enums\AuthenticationType;

$request = new GetSubscriptions();
AuthenticationType::forRequest($request)->value; // user
$request->useApplicationToken();
AuthenticationType::forRequest($request)->value; // application
```

`useApplicationToken(false)` switches back to user data. Subscription requests,
`GetFeedback` and `GetFeedbackRatingSummary` support this choice. See [authorization](/guide/authorize).
