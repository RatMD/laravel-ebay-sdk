<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\Tracking;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * GET /tracking
 * @see https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/tracking/getTracking
 */
class GetTracking implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/sell/edelivery_international_shipping/v1/tracking';

    /**
     * Create a new instance.
     * @param string $trackingNumber
     * @return void
     */
    public function __construct(
        public readonly string $trackingNumber,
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
            'tracking_number' => $this->trackingNumber,
        ];
    }
}
