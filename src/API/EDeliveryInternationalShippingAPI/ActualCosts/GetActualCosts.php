<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\EDeliveryInternationalShippingAPI\ActualCosts;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * GET /actual_costs
 * @see https://developer.ebay.com/develop/api/sell/edelivery_international_shipping_api/actual_costs/getActualCosts
 */
class GetActualCosts implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/sell/edelivery_international_shipping/v1/actual_costs';

    /**
     * Create a new instance.
     * @param null|string $trackingNumbers
     * @param null|string $transBeginTime
     * @param null|string $transEndTime
     * @return void
     */
    public function __construct(
        public readonly ?string $trackingNumbers = null,
        public readonly ?string $transBeginTime = null,
        public readonly ?string $transEndTime = null,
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
            'trans_begin_time' => $this->transBeginTime,
            'trans_end_time'   => $this->transEndTime,
        ];
    }
}
