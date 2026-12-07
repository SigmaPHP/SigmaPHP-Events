<?php

namespace SigmaPHP\Events\Tests\Examples;

use SigmaPHP\Events\Interfaces\ListenerInterface;
use SigmaPHP\Events\Tests\Examples\NewOrderEvent;

/**
 * Fake -- Validate Order Listener Class.
 */
class ValidateOrderListener implements ListenerInterface
{
    /**
     * Process a listener.
     *
     * @param object<NewOrderEvent> $event
     * @return void
     */
    public function handle(object $event) : void
    {
        $order = $event->getOrder();

        echo "Invalid order was created by user {$order->user}\n";

        $event->stopPropagation();
    }
}
