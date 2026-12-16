<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\PostOrderAPI\Cancellation;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * POST /cancellation/{cancelId}/reject
 * @see https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1cancellation~1{cancelId}~1reject/post
 */
class RejectCancellation implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/post-order/v2/cancellation/{cancelId}/reject';

    /**
     * Create a new instance.
     * @param string $cancelId
     * @param string $payload
     * @param null|string $marketplaceId
     * @return void
     */
    public function __construct(
        public readonly string $cancelId,
        public readonly string $payload,
        public readonly ?string $marketplaceId = null,
    ) { }

    /**
     * @inheritdoc
     */
    public function method(): HTTPMethod
    {
        return HTTPMethod::POST;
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
    public function headers(): array
    {
        return [
            'Content-Type'            => 'application/xml',
            'X-EBAY-C-MARKETPLACE-ID' => $this->marketplaceId,
        ];
    }

    /**
     * @inheritdoc
     */
    public function body(): string
    {
        return $this->payload;
    }
}
