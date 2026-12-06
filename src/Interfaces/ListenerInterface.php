<?php

namespace SigmaPHP\Events\Interfaces;

use SigmaPHP\Events\Interfaces\EventInterface;

/**
 * Listener interface.
 */
interface ListenerInterface
{
    /**
     * Process a listener.
     *
     * @param EventInterface $event
     * @return void
     */
    public function handle(EventInterface $event) : void;
}
