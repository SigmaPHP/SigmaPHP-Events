<?php

namespace SigmaPHP\Events\Interfaces;

use psr\EventDispatcher\EventDispatcherInterface;
use SigmaPHP\Events\Interfaces\EventInterface;
use SigmaPHP\Events\Interfaces\ListenerInterface;

/**
 * Dispatcher interface.
 */
interface DispatcherInterface extends EventDispatcherInterface
{
    /**
     * Register a new listener to an event.
     *
     * @param EventInterface|string $event
     * @param ListenerInterface|callable $callback
     * @param int $priority
     * @return void
     */
    public function addListener(
        EventInterface|string $event,
        ListenerInterface|callable $callback,
        int $priority = 0
    ): void;

    /**
     * Remove a listener attached to an event.
     *
     * @param EventInterface|string $event
     * @param ListenerInterface|callable $callback
     * @return void
     */
    public function removeListener(
        EventInterface|string $event,
        ListenerInterface|callable $callback,
    ): void;

    /**
     * Get listener priority.
     *
     * @param EventInterface|string $event
     * @param ListenerInterface|callable $callback
     * @return int
     */
    public function getListenerPriority(
        EventInterface|string $event,
        ListenerInterface|callable $callback,
    ): int;

    /**
     * Check if a listener is attached to an event.
     *
     * @param EventInterface|string $event
     * @param ListenerInterface|callable $callback
     * @return bool
     */
    public function hasListener(
        EventInterface|string $event,
        ListenerInterface|callable $callback
    ): bool;

    /**
     * Get all listeners attached to an event.
     *
     * @param EventInterface|string $event
     * @return array<ListenerInterface|callable>
     */
    public function getListeners(EventInterface|string $event): array;

    /**
     * Dispatching an event by calling of its attached listeners.
     *
     * @param object $event
     * @param array $params
     * @return object
     */
    public function dispatch(
        object $event,
        array $params = []
    ): object;
}
