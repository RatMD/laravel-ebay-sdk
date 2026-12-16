<?php declare(strict_types=1);

namespace Rat\eBaySDK\API\NotificationAPI\Subscription;

use Rat\eBaySDK\Concerns\CommonMethods;
use Rat\eBaySDK\Concerns\OptionalApplicationToken;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Enums\HTTPMethod;

/**
 * POST /subscription/{subscriptionId}/disable
 * @see https://developer.ebay.com/api-docs/sell/notification/resources/subscription/methods/disableSubscription
 */
class DisableSubscription implements BaseAPIRequest
{
    use CommonMethods, OptionalApplicationToken {
        OptionalApplicationToken::requiresCredentialsToken insteadof CommonMethods;
    }

    /**
     * API Resource Path
     * @var string
     */
    public const PATH = '/commerce/notification/v1/subscription/{subscriptionId}/disable';

    /**
     * Create a new instance.
     * @param string $subscriptionId
     * @return void
     */
    public function __construct(
        public readonly string $subscriptionId,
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
        return ['subscriptionId' => $this->subscriptionId];
    }
}
