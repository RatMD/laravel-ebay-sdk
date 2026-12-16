<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\TraditionalAPI\Account;

use Rat\eBaySDK\Concerns\CommonTraditions;
use Rat\eBaySDK\Contracts\TraditionalAPIRequest;
use Rat\eBaySDK\Support\XMLBody;

/**
 * SetShippingDiscountProfiles
 * @deprecated Scheduled for decommissioning on 2027-01-19.
 * @see https://developer.ebay.com/devzone/xml/docs/Reference/eBay/SetShippingDiscountProfiles.html
 */
class SetShippingDiscountProfiles implements TraditionalAPIRequest
{
    use CommonTraditions;

    /**
     * Create a new instance.
     * @param null|array|string $payload
     * @return void
     */
    public function __construct(
        public readonly null|array|string $payload = null,
    ) { }

    /**
     * @inheritdoc
     */
    public function body(): XMLBody
    {
        return new XMLBody($this->payload);
    }
}
