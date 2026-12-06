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
     * @param object<EventInterface> $event
     * @return void
     */
    public function handle(object $event) : void;
}
