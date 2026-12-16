<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\ClientRegistrationAPI\Register;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\ApiHost;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * POST /client/register
 * @see https://developer.ebay.com/api-docs/developer/client-registration/resources/register/methods/registerClient
 */
class RegisterClient implements BaseAPIRequest
{
    use CommonMethods;

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/developer/registration/v1/client/register';

    /**
     * Create a new instance.
     * @param array $payload
     * @param string|array $certificate
     * @param null|string|array $privateKey
     * @return void
     */
    public function __construct(
        public readonly array $payload,
        #[\SensitiveParameter] public readonly string|array $certificate,
        #[\SensitiveParameter] public readonly null|string|array $privateKey = null,
    ) { }

    /**
     * @inheritdoc
     */
    public function base(string $environment): ?string
    {
        return ApiHost::REGISTRATION->url($environment);
    }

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
    public function body(): array
    {
        return $this->payload;
    }
}
