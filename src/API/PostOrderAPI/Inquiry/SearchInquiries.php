<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\PostOrderAPI\Inquiry;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * GET /inquiry/search
 * @see https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1inquiry~1search/get
 */
class SearchInquiries implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/post-order/v2/inquiry/search';

    /**
     * Create a new instance.
     * @param null|string $fieldgroups
     * @param null|string $inquiryCreationDateRangeFrom
     * @param null|string $inquiryCreationDateRangeTo
     * @param null|string $inquiryStatus
     * @param null|string $itemId
     * @param null|string $limit
     * @param null|string $offset
     * @param null|string $orderId
     * @param null|string $sort
     * @param null|string $transactionId
     * @param null|string $marketplaceId
     * @return void
     */
    public function __construct(
        public readonly ?string $fieldgroups = null,
        public readonly ?string $inquiryCreationDateRangeFrom = null,
        public readonly ?string $inquiryCreationDateRangeTo = null,
        public readonly ?string $inquiryStatus = null,
        public readonly ?string $itemId = null,
        public readonly ?string $limit = null,
        public readonly ?string $offset = null,
        public readonly ?string $orderId = null,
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
            'fieldgroups'                      => $this->fieldgroups,
            'inquiry_creation_date_range_from' => $this->inquiryCreationDateRangeFrom,
            'inquiry_creation_date_range_to'   => $this->inquiryCreationDateRangeTo,
            'inquiry_status'                   => $this->inquiryStatus,
            'item_id'                          => $this->itemId,
            'limit'                            => $this->limit,
            'offset'                           => $this->offset,
            'order_id'                         => $this->orderId,
            'sort'                             => $this->sort,
            'transaction_id'                   => $this->transactionId,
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
