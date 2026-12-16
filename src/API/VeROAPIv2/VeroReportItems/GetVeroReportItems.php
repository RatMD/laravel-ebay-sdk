<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\VeROAPIv2\VeroReportItems;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * GET /vero_report_items
 * @see https://developer.ebay.com/develop/api/sell/vero_public_apis/vero_report_items/getVeroReportItems
 */
class GetVeroReportItems implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/commerce/vero/v2/vero_report_items';

    /**
     * Create a new instance.
     * @param null|string $filter
     * @param null|string $itemId
     * @param null|int $limit
     * @param null|int $offset
     * @return void
     */
    public function __construct(
        public readonly ?string $filter = null,
        public readonly ?string $itemId = null,
        public readonly ?int $limit = null,
        public readonly ?int $offset = null,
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
            'filter'  => $this->filter,
            'item_id' => $this->itemId,
            'limit'   => $this->limit,
            'offset'  => $this->offset,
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
