<?php

declare(strict_types=1);

namespace Wwwision\SubscriptionEngine\Subscription;

/**
 * The run mode of a subscription
 */
enum RunMode : string
{
    /**
     * Handle all events (default for projections)
     */
    case FROM_BEGINNING = 'FROM_BEGINNING';

    /**
     * Handle all events (default for event handlers that must not be triggered for events from the past)
     */
    case FROM_NOW = 'FROM_NOW';

    /**
     * Was meant for one-time processes, like migrations, but has never been implemented: It behaves exactly like {@see self::FROM_BEGINNING}
     *
     * @deprecated since 2.1, will be removed in 3.0. Use {@see self::FROM_BEGINNING} instead and call setup() to update existing subscriptions
     */
    case ONCE = 'ONCE';
}
