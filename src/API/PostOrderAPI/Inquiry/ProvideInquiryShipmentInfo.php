<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\PostOrderAPI\Inquiry;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * POST /inquiry/{inquiryId}/provide_shipment_info
 * @see https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1inquiry~1{inquiryId}~1provide_shipment_info/post
 */
class ProvideInquiryShipmentInfo implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/post-order/v2/inquiry/{inquiryId}/provide_shipment_info';

    /**
     * Create a new instance.
     * @param string $inquiryId
     * @param array $payload
     * @param null|string $marketplaceId
     * @return void
     */
    public function __construct(
        public readonly string $inquiryId,
        public readonly array $payload,
        public readonly ?string $marketplaceId = null,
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
            'inquiryId' => $this->inquiryId,
        ];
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
