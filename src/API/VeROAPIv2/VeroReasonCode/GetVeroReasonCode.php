<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\VeROAPIv2\VeroReasonCode;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * GET /vero_reason_code/{veroReasonCodeId}
 * @see https://developer.ebay.com/develop/api/sell/vero_public_apis/vero_reason_code/getVeroReasonCode
 */
class GetVeroReasonCode implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/commerce/vero/v2/vero_reason_code/{veroReasonCodeId}';

    /**
     * Create a new instance.
     * @param string $veroReasonCodeId
     * @return void
     */
    public function __construct(
        public readonly string $veroReasonCodeId,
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
            'veroReasonCodeId' => $this->veroReasonCodeId,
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
