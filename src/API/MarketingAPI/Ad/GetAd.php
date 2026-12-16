<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\MarketingAPI\Ad;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * GET /ad_campaign/{campaignId}/ad/{adId}
 * @see https://developer.ebay.com/api-docs/sell/marketing/resources/ad/methods/getAd
 */
class GetAd implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/sell/marketing/v1/ad_campaign/{campaignId}/ad/{adId}';

    /**
     * Create a new instance.
     * @param string $campaignId
     * @param string $adId
     * @param null|string $fieldGroups
     * @return void
     */
    public function __construct(
        public readonly string $campaignId,
        public readonly string $adId,
        public readonly ?string $fieldGroups = null,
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
        return ['campaignId' => $this->campaignId, 'adId' => $this->adId];
    }

    /**
     * @inheritdoc
     */
    public function query(): array
    {
        return ['fieldgroups' => $this->fieldGroups];
    }
}
