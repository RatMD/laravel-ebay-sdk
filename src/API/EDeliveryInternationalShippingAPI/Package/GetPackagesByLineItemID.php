<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\Package;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * GET /package/{orderLineItemId}/item
 * @see https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/package/getPackagesByLineItemID
 */
class GetPackagesByLineItemID implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/sell/edelivery_international_shipping/v1/package/{orderLineItemId}/item';

    /**
     * Create a new instance.
     * @param string $orderLineItemId
     * @return void
     */
    public function __construct(
        public readonly string $orderLineItemId,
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
    public function params(): array
    {
        return [
            'orderLineItemId' => $this->orderLineItemId,
        ];
    }
}
