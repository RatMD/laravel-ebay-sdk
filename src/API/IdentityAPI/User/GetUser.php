<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\IdentityAPI\User;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\ApiHost;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * GET /user
 * @see https://developer.ebay.com/api-docs/sell/identity/resources/user/methods/getUser
 */
class GetUser implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/commerce/identity/v1/user';

    /**
     * Create a new instance.
     * @return void
     */
    public function __construct() { }

    /**
     * @inheritdoc
     */
    public function base(string $environment): ?string
    {
        return ApiHost::SECURE->url($environment);
    }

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
}
