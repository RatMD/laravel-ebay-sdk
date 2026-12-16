<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\ComplianceAPI\ListingViolationSummary;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;
use Rat\eBaySDK\Exceptions\DecommissionedException;

/**
 * GET /listing_violation_summary
 * @deprecated Decommissioned on 2026-03-30.
 * @see https://developer.ebay.com/api-docs/sell/compliance/resources/listing_violation_summary/methods/getListingViolationsSummary
 */
class GetListingViolationsSummary implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/sell/compliance/v1/listing_violation_summary';

    /**
     * Create a new instance.
     * @param string $marketplaceId
     * @param string $complianceType
     * @return void
     */
    public function __construct(
        public readonly string $marketplaceId,
        public readonly string $complianceType,
    ) {
        throw new DecommissionedException('GetListingViolationsSummary was decommissioned on 2026-03-30.');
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
