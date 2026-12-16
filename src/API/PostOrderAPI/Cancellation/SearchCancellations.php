<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\PostOrderAPI\Cancellation;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * GET /cancellation/search
 * @see https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1cancellation~1search/get
 */
class SearchCancellations implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/post-order/v2/cancellation/search';

    /**
     * Create a new instance.
     * @param null|string $cancelId
     * @param null|string $creationDateRangeFrom
     * @param null|string $creationDateRangeTo
     * @param null|string $itemId
     * @param null|string $legacyOrderId
     * @param null|string $limit
     * @param null|string $offset
     * @param null|string $role
     * @param null|string $sort
     * @param null|string $transactionId
     * @param null|string $marketplaceId
     * @return void
     */
    public function __construct(
        public readonly ?string $cancelId = null,
        public readonly ?string $creationDateRangeFrom = null,
        public readonly ?string $creationDateRangeTo = null,
        public readonly ?string $itemId = null,
        public readonly ?string $legacyOrderId = null,
        public readonly ?string $limit = null,
        public readonly ?string $offset = null,
        public readonly ?string $role = null,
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
            'cancel_id'                => $this->cancelId,
            'creation_date_range_from' => $this->creationDateRangeFrom,
            'creation_date_range_to'   => $this->creationDateRangeTo,
            'item_id'                  => $this->itemId,
            'legacy_order_id'          => $this->legacyOrderId,
            'limit'                    => $this->limit,
            'offset'                   => $this->offset,
            'role'                     => $this->role,
            'sort'                     => $this->sort,
            'transaction_id'           => $this->transactionId,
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
