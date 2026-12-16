<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\PostOrderAPI\Cancellation;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * GET /cancellation/{cancelId}
 * @see https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1cancellation~1%7BcancelId%7D/get
 */
class GetCancellation implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/post-order/v2/cancellation/{cancelId}';

    /**
     * Create a new instance.
     * @param string $cancelId
     * @param null|string $fieldgroups
     * @param null|string $marketplaceId
     * @return void
     */
    public function __construct(
        public readonly string $cancelId,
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
            'cancelId' => $this->cancelId,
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
