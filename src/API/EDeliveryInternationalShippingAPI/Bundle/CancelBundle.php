<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\Bundle;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * POST /bundle/{bundleId}/cancel
 * @see https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/bundle/cancelBundle
 */
class CancelBundle implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/sell/edelivery_international_shipping/v1/bundle/{bundleId}/cancel';

    /**
     * Create a new instance.
     * @param string $bundleId
     * @return void
     */
    public function __construct(
        public readonly string $bundleId,
    ) { }

    /**
     * @inheritdoc
     */
    public function method(): HTTPMethod
    {
        return HTTPMethod::POST;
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
            'bundleId' => $this->bundleId,
        ];
    }
}
