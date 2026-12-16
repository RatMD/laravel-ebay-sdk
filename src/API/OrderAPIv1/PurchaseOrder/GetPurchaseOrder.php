<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\OrderAPIv1\PurchaseOrder;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\ApiHost;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * GET /purchase_order/{purchaseOrderId}
 * @see https://developer.ebay.com/develop/api/buy/order_api_v1/purchase_order/getPurchaseOrder
 */
class GetPurchaseOrder implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/buy/order/v1/purchase_order/{purchaseOrderId}';

    /**
     * Create a new instance.
     * @param string $purchaseOrderId
     * @return void
     */
    public function __construct(
        public readonly string $purchaseOrderId,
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
            'purchaseOrderId' => $this->purchaseOrderId,
        ];
    }

    /**
     * @inheritdoc
     */
    public function base(string $environment): ?string
    {
        return ApiHost::DEFAULT->url($environment);
    }
}
