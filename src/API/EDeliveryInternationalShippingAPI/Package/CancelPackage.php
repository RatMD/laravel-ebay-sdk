<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\Package;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * POST /package/{packageId}/cancel
 * @see https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/package/cancelPackage
 */
class CancelPackage implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/sell/edelivery_international_shipping/v1/package/{packageId}/cancel';

    /**
     * Create a new instance.
     * @param string $packageId
     * @return void
     */
    public function __construct(
        public readonly string $packageId,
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
            'packageId' => $this->packageId,
        ];
    }
}
