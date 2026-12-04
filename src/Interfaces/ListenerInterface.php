<?php

namespace SigmaPHP\Events\Interfaces;

/**
 * Listener interface.
 */
interface ListenerInterface
{
    /**
     * Process a listener.
     *
     * @param object $event
     * @return void
     */
    public function handle(object $event) : void;
}
