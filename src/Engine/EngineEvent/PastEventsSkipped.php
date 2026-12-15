<?php

declare(strict_types=1);

namespace Wwwision\SubscriptionEngine\Engine\EngineEvent;

use Wwwision\SubscriptionEngine\Subscription\Position;
use Wwwision\SubscriptionEngine\Subscription\Subscription;

/**
 * A booting subscriber with the run mode FROM_NOW, at the first event after a reset, starts at the end of the event log instead
 *
 * @implements EngineEvent<void>
 */
final readonly class PastEventsSkipped implements EngineEvent
{
    public function __construct(
        public Subscription $subscription,
        public Position $newPosition,
    ) {
    }

    public function logLevel(): int
    {
        return LOG_INFO;
    }

    public function __toString(): string
    {
        return sprintf('Subscription "%s" runs FROM_NOW, so it skipped the past events and has been set to ACTIVE at position %d', $this->subscription->id->value, $this->newPosition->value);
    }
}
