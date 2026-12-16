<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\VeROAPIv2\VeroReasonCode;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * GET /vero_reason_code
 * @see https://developer.ebay.com/develop/api/sell/vero_public_apis/vero_reason_code/getVeroReasonCodes
 */
class GetVeroReasonCodes implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/commerce/vero/v2/vero_reason_code';

    /**
     * Create a new instance.
     * @param null|string $marketplaceId
     * @return void
     */
    public function __construct(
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
    public function headers(): array
    {
        return [
            'X-EBAY-C-MARKETPLACE-ID' => $this->marketplaceId,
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
