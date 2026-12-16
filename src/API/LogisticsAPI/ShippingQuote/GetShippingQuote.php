<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\LogisticsAPI\ShippingQuote;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * GET /shipping_quote/{shippingQuoteId}
 * @see https://developer.ebay.com/develop/api/sell/logistics_api/shipping_quote/getShippingQuote
 */
class GetShippingQuote implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/sell/logistics/v1_beta/shipping_quote/{shippingQuoteId}';

    /**
     * Create a new instance.
     * @param string $shippingQuoteId
     * @return void
     */
    public function __construct(
        public readonly string $shippingQuoteId,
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
            'shippingQuoteId' => $this->shippingQuoteId,
        ];
    }
}
