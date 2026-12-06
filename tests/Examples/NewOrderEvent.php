<?php

namespace SigmaPHP\Events\Tests\Examples;

use SigmaPHP\Events\Event;
use SigmaPHP\Events\Tests\Examples\Order;

/**
 * Fake -- New Order Event Class.
 */
class NewOrderEvent extends Event
{
    /**
     * NewOrderEvent constructor.
     *
     * @param Order $order
     */
    public function __construct(
        protected Order $order,
    ) {}

    /**
     * Get order.
     *
     * @return Order
     */
    public function getOrder()
    {
        return $this->order;
    }
}
