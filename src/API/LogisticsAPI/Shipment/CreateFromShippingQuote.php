<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\LogisticsAPI\Shipment;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * POST /shipment/create_from_shipping_quote
 * @see https://developer.ebay.com/develop/api/sell/logistics_api/shipment/createFromShippingQuote
 */
class CreateFromShippingQuote implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/sell/logistics/v1_beta/shipment/create_from_shipping_quote';

    /**
     * Create a new instance.
     * @param string $marketplaceId
     * @param array $payload
     * @return void
     */
    public function __construct(
        public readonly string $marketplaceId,
        public readonly array $payload,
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
    public function headers(): array
    {
        return [
            'X-EBAY-C-MARKETPLACE-ID' => $this->marketplaceId,
        ];
    }

    /**
     * @inheritdoc
     */
    public function body(): array
    {
        return $this->payload;
    }
}
