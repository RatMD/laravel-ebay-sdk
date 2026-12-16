<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\HandoverSheet;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * GET /handover_sheet
 * @see https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/handover_sheet/getHandoverSheet
 */
class GetHandoverSheet implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/sell/edelivery_international_shipping/v1/handover_sheet';

    /**
     * Create a new instance.
     * @param string $trackingNumbers
     * @return void
     */
    public function __construct(
        public readonly string $trackingNumbers,
    ) { }

    /**
     * @inheritdoc
     */
    public function method(): HTTPMethod
    {
        return HTTPMethod::GET;
    }

    /**
     * @inheritdoc
     */
    public function path(): string
    {
        return self::PATH;
    }

    /**
     * @inheritdoc
     */
    public function query(): array
    {
        return [
            'tracking_numbers' => $this->trackingNumbers,
        ];
    }
}
