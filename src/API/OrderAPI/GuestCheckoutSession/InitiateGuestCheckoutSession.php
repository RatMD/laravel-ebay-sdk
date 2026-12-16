<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\OrderAPI\GuestCheckoutSession;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\ApiHost;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * POST /guest_checkout_session/initiate
 * @see https://developer.ebay.com/api-docs/buy/order/resources/guest_checkout_session/methods/initiateGuestCheckoutSession
 */
class InitiateGuestCheckoutSession implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/buy/order/v2/guest_checkout_session/initiate';

    /**
     * Create a new instance.
     * @param string $marketplaceId
     * @param null|string $endUserCtx
     * @param null|array $payload
     * @return void
     */
    public function __construct(
        public readonly string $marketplaceId,
        public readonly ?string $endUserCtx = null,
        public readonly ?array $payload = null,
    ) { }

    /**
     * @inheritdoc
     */
    public function base(string $environment): ?string
    {
        return ApiHost::CHECKOUT->url($environment);
    }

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
            'X-EBAY-C-ENDUSERCTX'       => $this->endUserCtx,
            'X-EBAY-C-MARKETPLACE-ID'   => $this->marketplaceId
        ];
    }

    /**
     * @inheritdoc
     */
    public function body(): ?array
    {
        return $this->payload;
    }

    /**
     * @inheritdoc
     */
    public function requiresCredentialsToken(): bool
    {
        return true;
    }
}
