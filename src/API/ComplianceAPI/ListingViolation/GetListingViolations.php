<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\ComplianceAPI\ListingViolation;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;
use Rat\eBaySDK\Support\FilterQuery;
use Rat\eBaySDK\Exceptions\DecommissionedException;

/**
 * GET /listing_violation
 * @deprecated Decommissioned on 2026-03-30.
 * @see https://developer.ebay.com/api-docs/sell/compliance/resources/listing_violation/methods/getListingViolations
 */
class GetListingViolations implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/sell/compliance/v1/listing_violation';

    /**
     * Create a new instance.
     * @param string $marketplaceId
     * @param string $complianceType
     * @param null|string $listingId
     * @param null|string|FilterQuery $filter
     * @param null|int $limit
     * @param null|int $offset
     * @return void
     */
    public function __construct(
        public readonly string $marketplaceId,
        public readonly string $complianceType,
        public readonly null|string $listingId = null,
        public readonly null|string|FilterQuery $filter = null,
        public readonly null|int $limit = 100,
        public readonly null|int $offset = 0,
    ) {
        throw new DecommissionedException('GetListingViolations was decommissioned on 2026-03-30.');
    }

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
            'compliance_type'   => $this->complianceType,
            'listing_id'        => $this->listingId,
            'filter'            => $this->filter,
            'limit'             => $this->limit,
            'offset'            => $this->offset,
        ];
    }

    /**
     * @inheritdoc
     */
    public function headers(): array
    {
        return [
            'X-EBAY-C-MARKETPLACE-ID'   => $this->marketplaceId
        ];
    }
}
