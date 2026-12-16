<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\NotificationAPI\PublicKey;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * GET /public_key/{publicKeyId}
 * @see https://developer.ebay.com/api-docs/sell/notification/resources/public_key/methods/getPublicKey
 */
class GetPublicKey implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/commerce/notification/v1/public_key/{publicKeyId}';

    /**
     * Create a new instance.
     * @param string $publicKeyId
     * @return void
     */
    public function __construct(
        public readonly string $publicKeyId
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
        return ['publicKeyId' => $this->publicKeyId];
    }

    /**
     * @inheritdoc
     */
    public function requiresCredentialsToken(): bool
    {
        return true;
    }
}
