<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\FeedBetaAPI\ItemGroup;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * GET /item_group
 * @deprecated Scheduled for decommissioning on 2027-05-17.
 * @see https://developer.ebay.com/api-docs/buy/feed/resources/item_group/methods/getItemGroupFeed
 */
class GetItemGroupFeed implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/buy/feed/v1_beta/item_group';

    /**
     * Create a new instance.
     * @param string $marketplaceId
     * @param string $feedScope
     * @param string $categoryId
     * @param null|string $date
     * @param null|string $range
     * @return void
     */
    public function __construct(
        public readonly string $marketplaceId,
        public readonly string $feedScope,
        public readonly string $categoryId,
        public readonly ?string $date = null,
        public readonly ?string $range = null,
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
    public function query(): array
    {
        return [
            'feed_scope'    => $this->feedScope,
            'category_id'   => $this->categoryId,
            'date'          => $this->date,
        ];
    }

    /**
     * @inheritdoc
     */
    public function headers(): array
    {
        return [
            'Accept'                    => 'application/json,text/tab-separated-values',
            'X-EBAY-C-MARKETPLACE-ID'   => $this->marketplaceId,
            'Range'                     => $this->range
        ];
    }

    /**
     * @inheritdoc
     */
    public function requiresCredentialsToken(): bool
    {
        return true;
    }
}
