<?php

namespace SigmaPHP\Events\Interfaces;

use psr\EventDispatcher\EventDispatcherInterface;

/**
 * Dispatcher interface.
 */
interface DispatcherInterface extends EventDispatcherInterface
{
    /**
     * Register a new listener to an event.
     *
     * @param object|string $event
     * @param callable $callback
     * @param int $priority
     * @return void
     */
    public function addListener(
        object|string $event,
        callable $callback,
        int $priority = 0
    ): void;

    /**
     * Remove a listener attached to an event.
     *
     * @param object|string $event
     * @param callable $callback
     * @return void
     */
    public function removeListener(
        object|string $event,
        callable $callback
    ): void;

    /**
     * Get listener priority.
     *
     * @param object|string $event
     * @param callable $callback
     * @return int
     */
    public function getListenerPriority(
        object|string $event,
        callable $callback
    ): int;

    /**
     * Check if a listener is attached to an event.
     *
     * @param object|string $event
     * @param callable $callback
     * @return bool
     */
    public function hasListener(object|string $event, callable $callback): bool;

    /**
     * Get all listeners attached to an event.
     *
     * @param object|string $event
     * @return array<object>
     */
    public function getListeners(object|string $event): array;

    /**
     * Dispatching an event by calling of its attached listeners.
     *
     * @param object|string $event
     * @param array $params
     * @return object|string
     */
    public function dispatch(
        object|string $event,
        array $params = []
    ): object|string;
}
