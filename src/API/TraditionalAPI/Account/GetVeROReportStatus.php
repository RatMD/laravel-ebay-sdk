<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\TraditionalAPI\Account;

use Rat\eBaySDK\Concerns\CommonTraditions;
use Rat\eBaySDK\Contracts\TraditionalAPIRequest;
use Rat\eBaySDK\Exceptions\DecommissionedException;
use Rat\eBaySDK\Support\XMLBody;

/**
 * GetVeROReportStatus
 * @deprecated Decommissioned on 2026-02-02.
 * @see https://developer.ebay.com/devzone/xml/docs/Reference/eBay/GetVeROReportStatus.html
 */
class GetVeROReportStatus implements TraditionalAPIRequest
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
        throw new DecommissionedException('GetVeROReportStatus was decommissioned on 2026-02-02.');
    }

    /**
     * @inheritdoc
     */
    public function body(): XMLBody
    {
        return new XMLBody($this->payload);
    }
}
