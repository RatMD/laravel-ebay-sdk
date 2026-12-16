<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\MarketingAPI\SellerPromotionalOffers;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * POST /seller_promotional_offers/activate_promotion
 * @see https://developer.ebay.com/develop/api/sell/marketing_api/seller_promotional_offers/activatePromotion
 */
class ActivatePromotion implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/sell/marketing/v1/seller_promotional_offers/activate_promotion';

    /**
     * Create a new instance.
     * @param string $marketplaceId
     * @param array $payload
     * @param null|string $acceptLanguage
     * @return void
     */
    public function __construct(
        public readonly string $marketplaceId,
        public readonly array $payload,
        public readonly ?string $acceptLanguage = null,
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
            'Accept-Language'         => $this->acceptLanguage,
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
