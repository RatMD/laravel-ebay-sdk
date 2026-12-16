# Requests and Responses

Each operation is a PHP class. The [reference](/reference/overview) shows the HTTP method,
full path, token type and production host. Supply the variables in each example from your
application. Comments show PHP types and defaults. You can omit optional arguments.

## Inspect a request

```php
use Rat\eBaySDK\API\InventoryAPI\InventoryItem\GetInventoryItem;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new GetInventoryItem('A/B#42');
$preview = $client->inspect($request);
// /sell/inventory/v1/inventory_item/A%2FB%2342
$path = $preview['uri']['path'];
```

`inspect()` builds and validates the request locally. It skips OAuth token retrieval.
See [debugging](/guide/issues/debug) before sharing output. Path values are encoded once.
Query strings support backed enums, booleans, stringable objects and comma-separated lists.
`FilterQuery` separates multiple filter expressions with commas.

## Check the result

```php
$client->setRefreshToken($refreshToken);
$response = $client->execute($request);
$response->throw();
$item = $response->content();
```

| Method | Meaning |
| --- | --- |
| `ok()` | The HTTP status is 2xx. A Trading failure may still return HTTP 200. |
| `successful()` / `failed()` | Check transport status, Trading acknowledgements and reported API or bulk errors. |
| `partiallyFailed()` | Trading returned `PartialFailure` or a bulk response contains both successes and failures. |
| `errors()` / `warnings()` | Return messages including item-level messages. Trading warnings alone do not fail a request. |
| `throw()` | Throw `Rat\eBaySDK\Exceptions\RequestException` on failure or return the response. |
| `header('Location')` / `location()` | Read the first header value case-insensitively, or `null` when missing. |

For a partial failure, inspect `$response->content()['responses']` and reconcile each item
before retrying. Replaying a successful write can duplicate work. Check `location()` for
creation responses with an empty body. Binary downloads are available through `$response->body`.

## Trading XML

The default compatibility level is `1489`. Existing environment overrides still apply.
OAuth calls send the user token in `X-EBAY-API-IAF-TOKEN`. Keep it out of `RequesterCredentials`.
The legacy token management calls use application credentials. Only `GetSellerList`
defaults to `DetailLevel=ReturnAll`. Set a different level explicitly in the payload if needed.

```php
use Rat\eBaySDK\API\TraditionalAPI\Listing\GetItem;
use Rat\eBaySDK\Client;

$request = new GetItem([
    'ItemID' => $itemId,
    'DetailLevel' => 'ReturnAll',
    'IncludeItemSpecifics' => true,
]);
$xml = app(Client::class)->inspect($request)['body'];
```

Array payloads escape XML text, serialize booleans as `true` or `false` and use backed enum
values. Lists repeat the named element. For example, an attributed amount can be expressed as
`['StartPrice' => ['@attributes' => ['currencyID' => 'EUR'], '@value' => '19.95']]`.
A raw XML fragment is inserted as supplied. Use trusted XML only.

## Files

`UploadVideo` takes a readable local file path and streams its bytes as
`application/octet-stream`. Guzzle derives the content length from the stream. For a partial
upload, pass a file containing the requested bytes and the corresponding `contentRange`.
The legacy `fileName` argument has no effect on a binary upload.

`UploadPostOrderDocument` uses multipart form data. Supply a readable document up to 5 MB,
the usage type, entity type and entity ID. Read the resulting document URL with `location()`.
Feed Beta downloads accept TSV and JSON responses. Check the status before saving the file.
