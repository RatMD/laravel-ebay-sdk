<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\FinancesAPI\Transfer;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\ApiHost;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * GET /transfer/{transferId}
 * @see https://developer.ebay.com/api-docs/sell/finances/resources/transfer/methods/getTransfer
 */
class GetTransfer implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/sell/finances/v1/transfer/{transferId}';

    /**
     * Create a new instance.
     * @param string $marketplaceId
     * @param string $transferId
     * @return void
     */
    public function __construct(
        public readonly string $marketplaceId,
        public readonly string $transferId,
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
        return ['transferId' => $this->transferId];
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

    /**
     * @inheritdoc
     */
    public function base(string $environment): ?string
    {
        return ApiHost::SECURE->url($environment);
    }
}
