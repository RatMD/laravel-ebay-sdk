# MarketplaceId Enum

<DocsBadge path="sell/account/types/ba:MarketplaceIdEnum" />

This enumerated type defines the unique eBay-assigned IDs for each of the eBay marketplaces.

| Value            | Description           |
| ---------------- | --------------------- |
| `EBAY_AT`        | Indicates the eBay marketplace for Austria ([https://www.ebay.at](https://www.ebay.at)). |
| `EBAY_AU`        | Indicates the eBay marketplace for Australia ([https://www.ebay.com.au](https://www.ebay.com.au)). |
| `EBAY_BE`        | Indicates the eBay marketplace for Belgium ([https://www.ebay.be/](https://www.ebay.be/)). |
| `EBAY_CA`        | Indicates the eBay marketplace for Canada ([https://www.ebay.ca](https://www.ebay.ca)). |
| `EBAY_CH`        | Indicates the eBay marketplace for Switzerland ([https://www.ebay.ch](https://www.ebay.ch)). |
| `EBAY_CN`        | Reserved for future use. |
| `EBAY_CZ`        | Reserved for future use. |
| `EBAY_DE`        | Indicates the eBay marketplace for Germany ([https://www.ebay.de](https://www.ebay.de)). |
| `EBAY_DK`        | Reserved for future use. |
| `EBAY_ES`        | Indicates the eBay marketplace for Spain ([https://www.ebay.es](https://www.ebay.es)). |
| `EBAY_FI`        | Reserved for future use. |
| `EBAY_FR`        | Indicates the eBay marketplace for France ([https://www.ebay.fr](https://www.ebay.fr)). |
| `EBAY_GB`        | Indicates the eBay marketplace for the United Kingdom. ([https://www.ebay.co.uk](https://www.ebay.co.uk)). |
| `EBAY_GR`        | Reserved for future use. |
| `EBAY_HK`        | Indicates the eBay marketplace for Hong Kong ([https://www.ebay.com.hk](https://www.ebay.com.hk)). |
| `EBAY_HU`        | Reserved for future use. |
| `EBAY_ID`        | Reserved for future use. |
| `EBAY_IE`        | Indicates the eBay marketplace for Ireland ([https://www.ebay.ie](https://www.ebay.ie)). |
| `EBAY_IL`        | Reserved for future use. |
| `EBAY_IN`        | Reserved for future use. |
| `EBAY_IT`        | Indicates the eBay marketplace for Italy ([https://www.ebay.it](https://www.ebay.it)). |
| `EBAY_JP`        | Reserved for future use. |
| `EBAY_MY`        | Indicates the eBay marketplace for Malaysia ([https://www.ebay.com.my](https://www.ebay.com.my)). |
| `EBAY_NL`        | Indicates the eBay marketplace for the Netherlands ([https://www.ebay.nl](https://www.ebay.nl)). |
| `EBAY_NO`        | Reserved for future use. |
| `EBAY_NZ`        | Reserved for future use. |
| `EBAY_PE`        | Reserved for future use. |
| `EBAY_PH`        | Indicates the eBay marketplace for the Philippines ([https://www.ebay.ph](https://www.ebay.ph)). |
| `EBAY_PL`        | Indicates the eBay marketplace for Poland ([https://www.ebay.pl](https://www.ebay.pl)). |
| `EBAY_PR`        | Reserved for future use. |
| `EBAY_PT`        | Reserved for future use. |
| `EBAY_RU`        | Reserved for future use. |
| `EBAY_SE`        | Reserved for future use. |
| `EBAY_SG`        | Indicates the eBay marketplace for Singapore ([https://www.ebay.com.sg](https://www.ebay.com.sg)). |
| `EBAY_TH`        | Indicates the eBay marketplace for Thailand ([https://info.ebay.co.th](https://info.ebay.co.th)). |
| `EBAY_TW`        | Indicates the eBay marketplace for Taiwan ([https://www.ebay.com.tw](https://www.ebay.com.tw)).|
| `EBAY_US`        | Indicates the eBay marketplace for the United States ([https://www.ebay.com](https://www.ebay.com)). |
| `EBAY_VN`        | Indicates the eBay marketplace for Vietnam ([https://www.ebay.vn](https://www.ebay.vn)). |
| `EBAY_ZA`        | Reserved for future use. |
| `EBAY_HALF_US`   | No longer used. |
| `EBAY_MOTORS_US` | Indicates the parent category for "Auto Parts and Vehicles" on the EBAY_US marketplace ([https://www.ebay.com/motors](https://www.ebay.com/motors)). |

## Example

```php
use Rat\eBaySDK\Enums\MarketplaceId;

MarketplaceId::EBAY_AT;
```
