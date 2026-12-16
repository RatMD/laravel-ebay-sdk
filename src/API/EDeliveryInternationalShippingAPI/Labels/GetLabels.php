<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\Labels;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * GET /labels
 * @see https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/labels/getLabels
 */
class GetLabels implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/sell/edelivery_international_shipping/v1/labels';

    /**
     * Create a new instance.
     * @param string $trackingNumbers
     * @param null|int $pageSize
     * @param null|string $printPreference
     * @return void
     */
    public function __construct(
        public readonly string $trackingNumbers,
        public readonly ?int $pageSize = null,
        public readonly ?string $printPreference = null,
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
            'page_size'        => $this->pageSize,
            'print_preference' => $this->printPreference,
            'tracking_numbers' => $this->trackingNumbers,
        ];
    }
}
