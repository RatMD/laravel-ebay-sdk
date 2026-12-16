---
outline: deep
---
# Translation API

<Badge type="warning" style="margin-left:0.75rem;">v1_beta.1.6</Badge> <DocsBadge path="sell/translation/static/overview.html" />

The Translation API provides machine translation to help bring inventory to new markets. The
Translation API translates common commerce content, such as the title of an item to help present
marketplace listings to buyers in different countries or regions. The Translation API takes foreign
language search queries from the buyer and translates them for the target marketplace, as well.

## Language

### Translate <DocsBadge path="https://developer.ebay.com/api-docs/sell/translation/resources/language/methods/translate" />

<ResourcePath method="POST">/commerce/translation/v1_beta/translate</ResourcePath>

Application token · `api.ebay.com`

This method translates listing title and listing description text from one language into another.
For a full list of supported language translations, see the [TranslationLanguage Enum](/reference/enums/translation-language).


```php
use Rat\eBaySDK\API\TranslationAPI\Language\Translate;
use Rat\eBaySDK\Client;

$client = app(Client::class);
$request = new Translate(
    payload: $payload, // array
);
$response = $client->execute($request);
```

::: details Example Request Payload
```php
use Rat\eBaySDK\Enums\TranslationContext;
use Rat\eBaySDK\Enums\TranslationLanguage;

$payload = [
    'from' => TranslationLanguage::EN,
    'text' => ['Hello World'],
    'to' => TranslationLanguage::DE,
    'translationContext' => TranslationContext::ITEM_TITLE,
];
```
:::

::: details Example Response Body
```php
$response = [
    'from' => 'en',
    'to' => 'de',
    'translations' => [
        [
            'originalText' => 'Hello World',
            'translatedText' => 'Hallo Welt'
        ]
    ]
];
```
:::
