<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\PostOrderAPI\Return;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * GET /return/{returnId}
 * @see https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1return~1%7BreturnId%7D/get
 */
class GetReturn implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/post-order/v2/return/{returnId}';

    /**
     * Create a new instance.
     * @param string $returnId
     * @param null|string $fieldgroups
     * @param null|string $marketplaceId
     * @return void
     */
    public function __construct(
        public readonly string $returnId,
        public readonly ?string $fieldgroups = null,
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
            'returnId' => $this->returnId,
        ];
    }

    /**
     * @inheritdoc
     */
    public function query(): array
    {
        return [
            'fieldgroups' => $this->fieldgroups,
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
