<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\MediaAPI\PostOrder;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\ApiHost;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * DELETE /post_order/document/{documentId}
 * @see https://developer.ebay.com/develop/api/commerce/media_api/post_order/removePostOrderDocument
 */
class RemovePostOrderDocument implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/commerce/media/v1_beta/post_order/document/{documentId}';

    /**
     * Create a new instance.
     * @param string $documentId
     * @return void
     */
    public function __construct(
        public readonly string $documentId,
    ) { }

    /**
     * @inheritdoc
     */
    public function method(): HTTPMethod
    {
        return HTTPMethod::DELETE;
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
            'documentId' => $this->documentId,
        ];
    }

    /**
     * @inheritdoc
     */
    public function base(string $environment): ?string
    {
        return ApiHost::SECURE->url($environment);
    }
}
