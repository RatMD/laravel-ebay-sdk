<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\PostOrderAPI\CaseManagement;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * GET /casemanagement/search
 * @see https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1casemanagement~1search/get
 */
class SearchCases implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/post-order/v2/casemanagement/search';

    /**
     * Create a new instance.
     * @param null|string $caseCreationDateRangeFrom
     * @param null|string $caseCreationDateRangeTo
     * @param null|string $caseStatusFilter
     * @param null|string $fieldgroups
     * @param null|string $itemId
     * @param null|string $limit
     * @param null|string $offset
     * @param null|string $orderId
     * @param null|string $returnId
     * @param null|string $sort
     * @param null|string $transactionId
     * @param null|string $marketplaceId
     * @return void
     */
    public function __construct(
        public readonly ?string $caseCreationDateRangeFrom = null,
        public readonly ?string $caseCreationDateRangeTo = null,
        public readonly ?string $caseStatusFilter = null,
        public readonly ?string $fieldgroups = null,
        public readonly ?string $itemId = null,
        public readonly ?string $limit = null,
        public readonly ?string $offset = null,
        public readonly ?string $orderId = null,
        public readonly ?string $returnId = null,
        public readonly ?string $sort = null,
        public readonly ?string $transactionId = null,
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
    public function query(): array
    {
        return [
            'case_creation_date_range_from' => $this->caseCreationDateRangeFrom,
            'case_creation_date_range_to'   => $this->caseCreationDateRangeTo,
            'case_status_filter'            => $this->caseStatusFilter,
            'fieldgroups'                   => $this->fieldgroups,
            'item_id'                       => $this->itemId,
            'limit'                         => $this->limit,
            'offset'                        => $this->offset,
            'order_id'                      => $this->orderId,
            'return_id'                     => $this->returnId,
            'sort'                          => $this->sort,
            'transaction_id'                => $this->transactionId,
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
}
