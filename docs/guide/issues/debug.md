# Debugging

Use `inspect()` to check the HTTP method, encoded path, headers and body before sending a request.
It runs local validation by default and skips OAuth token retrieval.

```php
use Rat\eBaySDK\API\InventoryAPI\InventoryItem\GetInventoryItem;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$preview = $client->inspect(new GetInventoryItem('A/B#42'));

dump($preview['method'], $preview['uri']['path']);
```

> [!WARNING]
> Request bodies and URLs can contain customer data. Review and redact the output before sharing it.

The client does not follow redirects. See [Requests and Responses](/guide/requests) for
Trading acknowledgements, partial failures and HTTP status checks.
