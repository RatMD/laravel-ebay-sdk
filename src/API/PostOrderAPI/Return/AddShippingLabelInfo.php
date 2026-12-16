<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\PostOrderAPI\Return;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * POST /return/{returnId}/add_shipping_label
 * @see https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1return~1{returnId}~1add_shipping_label/post
 */
class AddShippingLabelInfo implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/post-order/v2/return/{returnId}/add_shipping_label';

    /**
     * Create a new instance.
     * @param string $returnId
     * @param array $payload
     * @param null|string $marketplaceId
     * @return void
     */
    public function __construct(
        public readonly string $returnId,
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
            'returnId' => $this->returnId,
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
