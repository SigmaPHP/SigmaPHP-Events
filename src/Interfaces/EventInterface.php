<?php

namespace SigmaPHP\Events\Interfaces;

use Psr\EventDispatcher\StoppableEventInterface;

/**
 * Event interface.
 */
interface EventInterface extends StoppableEventInterface
{
    /**
     * Check if propagation stopped.
     *
     * @return bool
     */
    public function isPropagationStopped() : bool;

    /**
     * Stop propagation.
     *
     * @return void
     */
    public function stopPropagation() : void;
}
