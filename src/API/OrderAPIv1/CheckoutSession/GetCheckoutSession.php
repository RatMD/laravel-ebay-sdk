<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\OrderAPIv1\CheckoutSession;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\ApiHost;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * GET /checkout_session/{checkoutSessionId}
 * @see https://developer.ebay.com/develop/api/buy/order_api_v1/checkout_session/getCheckoutSession
 */
class GetCheckoutSession implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/buy/order/v1/checkout_session/{checkoutSessionId}';

    /**
     * Create a new instance.
     * @param string $checkoutSessionId
     * @param string $marketplaceId
     * @param null|string $endUserCtx
     * @return void
     */
    public function __construct(
        public readonly string $checkoutSessionId,
        public readonly string $marketplaceId,
        public readonly ?string $endUserCtx = null,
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
            'checkoutSessionId' => $this->checkoutSessionId,
        ];
    }

    /**
     * @inheritdoc
     */
    public function headers(): array
    {
        return [
            'X-EBAY-C-ENDUSERCTX'     => $this->endUserCtx,
            'X-EBAY-C-MARKETPLACE-ID' => $this->marketplaceId,
        ];
    }

    /**
     * @inheritdoc
     */
    public function base(string $environment): ?string
    {
        return ApiHost::CHECKOUT->url($environment);
    }
}
