<?php

declare(strict_types=1);

namespace Wwwision\SubscriptionEngine\Engine\EngineEvent;

use Wwwision\SubscriptionEngine\Subscription\RunMode;
use Wwwision\SubscriptionEngine\Subscription\Subscription;

/**
 * The run mode of a subscriber differed from the one of its subscription, which has been updated
 *
 * @implements EngineEvent<void>
 */
final readonly class SubscriptionRunModeChanged implements EngineEvent
{
    public function __construct(
        public Subscription $subscription,
        public RunMode $previousRunMode,
        public RunMode $newRunMode,
    ) {
    }

    public function logLevel(): int
    {
        return LOG_INFO;
    }

    public function __toString(): string
    {
        return sprintf('Run mode of subscription "%s" has been changed from %s to %s', $this->subscription->id->value, $this->previousRunMode->value, $this->newRunMode->value);
    }
}
