<?php declare(strict_types=1);

namespace Rat\eBaySDK\Enums;

enum ApiHost: string
{
    /**
     * Default host for REST and Trading API requests.
     */
    case DEFAULT = 'api';

    /**
     * Host for selected resources such as payouts and payment disputes.
     */
    case SECURE = 'apiz';

    /**
     * Host for image and video requests.
     */
    case MEDIA = 'apim';

    /**
     * Host for guest and member checkout sessions.
     */
    case CHECKOUT = 'apix';

    /**
     * Host for third-party provider registration.
     */
    case REGISTRATION = 'tppz';

    /**
     * Host for OAuth user authorization.
     */
    case AUTH = 'auth';

    /**
     * Resolve the environment URL.
     * @param string $environment 
     * @return string 
     */
    public function url(string $environment): string
    {
        $domain = $environment === 'production' ? 'ebay.com' : 'sandbox.ebay.com';
        return "https://{$this->value}.{$domain}";
    }
}
