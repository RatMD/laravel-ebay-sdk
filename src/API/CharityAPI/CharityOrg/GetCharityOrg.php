<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\CharityAPI\CharityOrg;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * GET /charity_org/{charityOrgId}
 * @see https://developer.ebay.com/develop/api/commerce/charity_api/charity_org/getCharityOrg
 */
class GetCharityOrg implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/commerce/charity/v1/charity_org/{charityOrgId}';

    /**
     * Create a new instance.
     * @param string $charityOrgId
     * @param string $marketplaceId
     * @return void
     */
    public function __construct(
        public readonly string $charityOrgId,
        public readonly string $marketplaceId,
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
            'charityOrgId' => $this->charityOrgId,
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
    public function requiresCredentialsToken(): bool
    {
        return true;
    }
}
