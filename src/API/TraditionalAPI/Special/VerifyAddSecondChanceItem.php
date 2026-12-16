<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\TraditionalAPI\Special;

use Rat\eBaySDK\Concerns\CommonTraditions;
use Rat\eBaySDK\Contracts\TraditionalAPIRequest;
use Rat\eBaySDK\Exceptions\DecommissionedException;
use Rat\eBaySDK\Support\XMLBody;

/**
 * VerifyAddSecondChanceItem
 * @deprecated Scheduled for decommissioning on 2027-06-30.
 * @see https://developer.ebay.com/devzone/xml/docs/Reference/eBay/VerifyAddSecondChanceItem.html
 */
class VerifyAddSecondChanceItem implements TraditionalAPIRequest
{
    use CommonTraditions;

    /**
     * Create a new instance.
     * @param null|array|string $payload
     * @return void
     */
    public function __construct(
        public readonly null|array|string $payload = null,
    ) {
        if (gmdate('Y-m-d') >= '2027-06-30') {
            throw new DecommissionedException('VerifyAddSecondChanceItem was decommissioned on 2027-06-30.');
        }
    }

    /**
     * @inheritdoc
     */
    public function body(): XMLBody
    {
        return new XMLBody($this->payload);
    }
}
