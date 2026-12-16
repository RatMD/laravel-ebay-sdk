<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\OrderAPIv1\CheckoutSession;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\ApiHost;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * POST /checkout_session/{checkoutSessionId}/update_add_on_services_status
 * @see https://developer.ebay.com/develop/api/buy/order_api_v1/checkout_session/updateAddonServicesStatus
 */
class UpdateAddonServicesStatus implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/buy/order/v1/checkout_session/{checkoutSessionId}/update_add_on_services_status';

    /**
     * Create a new instance.
     * @param string $checkoutSessionId
     * @param string $marketplaceId
     * @param array $payload
     * @param null|string $endUserCtx
     * @return void
     */
    public function __construct(
        public readonly string $checkoutSessionId,
        public readonly string $marketplaceId,
        public readonly array $payload,
        public readonly ?string $endUserCtx = null,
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
    public function body(): array
    {
        return $this->payload;
    }

    /**
     * @inheritdoc
     */
    public function base(string $environment): ?string
    {
        return ApiHost::CHECKOUT->url($environment);
    }
}
