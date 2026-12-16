<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\LogisticsAPI\Shipment;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * POST /shipment/{shipmentId}/cancel
 * @see https://developer.ebay.com/develop/api/sell/logistics_api/shipment/cancelShipment
 */
class CancelShipment implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/sell/logistics/v1_beta/shipment/{shipmentId}/cancel';

    /**
     * Create a new instance.
     * @param string $shipmentId
     * @return void
     */
    public function __construct(
        public readonly string $shipmentId,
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
            'shipmentId' => $this->shipmentId,
        ];
    }
}
