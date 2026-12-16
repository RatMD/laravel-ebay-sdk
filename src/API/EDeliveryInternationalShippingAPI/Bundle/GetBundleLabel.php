<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\Bundle;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * GET /bundle/{bundleId}/label
 * @see https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/bundle/getBundleLabel
 */
class GetBundleLabel implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/sell/edelivery_international_shipping/v1/bundle/{bundleId}/label';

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
            'bundleId' => $this->bundleId,
        ];
    }
}
