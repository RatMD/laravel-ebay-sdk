<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\PostOrderAPI\CaseManagement;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * POST /casemanagement/{caseId}/appeal
 * @see https://developer.ebay.com/develop/api/spec/post_order_api.json#/paths/~1post-order~1v2~1casemanagement~1{caseId}~1appeal/post
 */
class AppealCaseDecision implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/post-order/v2/casemanagement/{caseId}/appeal';

    /**
     * Create a new instance.
     * @param string $caseId
     * @param array $payload
     * @param null|string $marketplaceId
     * @return void
     */
    public function __construct(
        public readonly string $caseId,
        public readonly array $payload,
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
            'caseId' => $this->caseId,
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

    /**
     * @inheritdoc
     */
    public function body(): array
    {
        return $this->payload;
    }
}
