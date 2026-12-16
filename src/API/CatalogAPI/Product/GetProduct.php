<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\CatalogAPI\Product;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * GET /product/{epid}
 * @see https://developer.ebay.com/api-docs/sell/catalog/resources/product/methods/getProduct
 */
class GetProduct implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/commerce/catalog/v1_beta/product/{epid}';

    /**
     * Create a new instance.
     * @param string $epid
     * @param null|string $marketplaceId
     * @return void
     */
    public function __construct(
        public readonly string $epid,
        public readonly ?string $marketplaceId = null,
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
            'epid' => $this->epid,
        ];
    }

    /**
     * @inheritdoc
     */
    public function headers(): array
    {
        return ['X-EBAY-C-MARKETPLACE-ID' => $this->marketplaceId];
    }
}
