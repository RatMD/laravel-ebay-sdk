<?php declare(strict_types=1);

namespace Rat\eBaySDK\Enums;

use Rat\eBaySDK\API\ClientRegistrationAPI\Register\RegisterClient;
use Rat\eBaySDK\Contracts\BaseAPIRequest;
use Rat\eBaySDK\Contracts\TraditionalAPIRequest;

enum AuthenticationType: string
{
    /**
     * OAuth bearer token for requests on behalf of a user.
     */
    case USER = 'user';

    /**
     * OAuth bearer token obtained with client credentials.
     */
    case APPLICATION = 'application';

    /**
     * Client registration with mutual TLS and no OAuth token.
     */
    case NONE = 'none';

    /**
     * Trading API user token in the X-EBAY-API-IAF-TOKEN header.
     */
    case TRADING = 'trading';

    /**
     * Application credentials for legacy Auth'n'Auth token management.
     */
    case LEGACY = 'legacy';

    /**
     * Post-Order API user token with the IAF authorization scheme.
     */
    case POST_ORDER = 'post_order';

    /**
     * Resolve the authentication scheme without requesting a token.
     * @param BaseAPIRequest $request 
     * @return AuthenticationType 
     */
    public static function forRequest(BaseAPIRequest $request): self
    {
        if ($request instanceof TraditionalAPIRequest) {
            return match ($request->callName()) {
                'GetSessionID', 'FetchToken', 'GetTokenStatus', 'RevokeToken' => self::LEGACY,
                default => self::TRADING,
            };
        }
        if ($request instanceof RegisterClient) {
            return self::NONE;
        }
        if (str_starts_with($request->path(), '/post-order/')) {
            return self::POST_ORDER;
        }
        return $request->requiresCredentialsToken() ? self::APPLICATION : self::USER;
    }
}
