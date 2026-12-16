# ApiHost

`Rat\eBaySDK\Enums\ApiHost` resolves the origin for an operation. The reference shows
production hosts. The client automatically uses the equivalent sandbox URL in development
when `EBAY_API_ENVIRONMENT=sandbox`.

| Case | Value | Used for |
| --- | --- | --- |
| `DEFAULT` | `api` | Standard REST and Trading calls, billing activities, document uploads and purchase order retrieval |
| `SECURE` | `apiz` | Most Finances calls, payment disputes, signing keys, identity, leads and post-order documents |
| `MEDIA` | `apim` | Image and video operations |
| `CHECKOUT` | `apix` | Guest and member checkout sessions |
| `REGISTRATION` | `tppz` | Client registration |
| `AUTH` | `auth` | User authorization |

```php
use Rat\eBaySDK\Enums\ApiHost;

ApiHost::MEDIA->url('sandbox'); // https://apim.sandbox.ebay.com
ApiHost::SECURE->url('production'); // https://apiz.ebay.com
```
