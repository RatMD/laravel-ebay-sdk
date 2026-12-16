<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\CharityAPI\CharityOrg;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * GET /charity_org
 * @see https://developer.ebay.com/develop/api/commerce/charity_api/charity_org/getCharityOrgs
 */
class GetCharityOrgs implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/commerce/charity/v1/charity_org';

    /**
     * Create a new instance.
     * @param string $marketplaceId
     * @param null|int $limit
     * @param null|int $offset
     * @param null|string $q
     * @param null|string $registrationIds
     * @return void
     */
    public function __construct(
        public readonly string $marketplaceId,
        public readonly ?int $limit = null,
        public readonly ?int $offset = null,
        public readonly ?string $q = null,
        public readonly ?string $registrationIds = null,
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
            'limit'            => $this->limit,
            'offset'           => $this->offset,
            'q'                => $this->q,
            'registration_ids' => $this->registrationIds,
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
