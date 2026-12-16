<?php declare(strict_types=1);

namespace Rat\eBaySDK\Notifications;

/**
 * This notification is sent to a subscribed buyer when an item in the buyer's
 * shopping cart is about to end. This event has a TimeLeft property that defines
 * the 'ending soon' threshold value.
 *
 * @deprecated Scheduled for decommissioning on 2027-01-11.
 * @see https://developer.ebay.com/devzone/xml/docs/reference/ebay/types/NotificationEventTypeCodeType.html
 */
class ShoppingCartItemEndingSoon
{
    /**
     * Create a new event instance.
     */
    public function __construct(
        public readonly array $headers,
        public readonly array $payload,
	) { }
}
