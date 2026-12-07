<?php

namespace SigmaPHP\Events\Tests\Examples;

use SigmaPHP\Events\Interfaces\ListenerInterface;
use SigmaPHP\Events\Tests\Examples\NewOrderEvent;

/**
 * Fake -- New Order Listener Class.
 */
class NewOrderListener implements ListenerInterface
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

        echo "New order was created by user {$order->user} " .
             "with total {$order->total}\n";
    }
}
