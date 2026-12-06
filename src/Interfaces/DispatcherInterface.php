<?php

namespace SigmaPHP\Events\Interfaces;

use Psr\EventDispatcher\EventDispatcherInterface;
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
     * @param object<EventInterface>|string $event
     * @param object<ListenerInterface>|callable $callback
     * @param int $priority
     * @return void
     */
    public function addListener(
        object|string $event,
        object|callable $callback,
        int $priority = 0
    ): void;

    /**
     * Remove a listener attached to an event.
     *
     * @param object<EventInterface>|string $event
     * @param object<ListenerInterface>|callable $callback
     * @return void
     */
    public function removeListener(
        object|string $event,
        object|callable $callback,
    ): void;

    /**
     * Get listener priority.
     *
     * @param object<EventInterface>|string $event
     * @param object<ListenerInterface>|callable $callback
     * @return int
     */
    public function getListenerPriority(
        object|string $event,
        object|callable $callback,
    ): int;

    /**
     * Check if a listener is attached to an event.
     *
     * @param object<EventInterface>|string $event
     * @param object<ListenerInterface>|callable $callback
     * @return bool
     */
    public function hasListener(
        object|string $event,
        object|callable $callback
    ): bool;

    /**
     * Get all listeners attached to an event.
     *
     * @param object<EventInterface>|string $event
     * @return array<object<ListenerInterface>|callable>
     */
    public function getListeners(object|string $event): array;

    /**
     * Dispatching an event by calling of its attached listeners.
     *
     * @param object<EventInterface>|string $event
     * @param array $params
     * @return object<EventInterface>|string
     */
    public function dispatch(
        object|string $event,
        array $params = []
    ): object|string;
}
