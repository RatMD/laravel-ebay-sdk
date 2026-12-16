<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\TraditionalAPI\Special;

use Rat\eBaySDK\Concerns\CommonTraditions;
use Rat\eBaySDK\Contracts\TraditionalAPIRequest;
use Rat\eBaySDK\Exceptions\DecommissionedException;
use Rat\eBaySDK\Support\XMLBody;

/**
 * GetAdFormatLeads
 * @deprecated Decommissioned on 2026-09-21.
 * @see https://developer.ebay.com/devzone/xml/docs/Reference/eBay/GetAdFormatLeads.html
 */
class GetAdFormatLeads implements TraditionalAPIRequest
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
        throw new DecommissionedException('GetAdFormatLeads was decommissioned on 2026-09-21.');
    }

    /**
     * @inheritdoc
     */
    public function body(): XMLBody
    {
        return new XMLBody($this->payload);
    }
}
