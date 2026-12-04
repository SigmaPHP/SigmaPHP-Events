<?php

namespace SigmaPHP\Events;

use SigmaPHP\Events\Interfaces\EventInterface;

/**
 * Event class.
 */
class Event implements EventInterface
{
    /**
     * @var bool $stopped
     */
    protected bool $stopped = false;

    /**
     * Check if propagation stopped.
     *
     * @return bool
     */
    public function isPropagationStopped() : bool
    {
        return $this->stopped;
    }

    /**
     * Stop propagation.
     *
     * @return void
     */
    public function stopPropagation() : void
    {
        $this->stopped = true;
    }
}
