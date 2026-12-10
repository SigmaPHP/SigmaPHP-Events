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
     * @param string $event
     * @param string|callable $callback
     * @param int $priority
     * @return void
     */
    public function addListener(
        string $event,
        string|callable $callback,
        int $priority = 0
    ): void;

    /**
     * Remove a listener attached to an event.
     *
     * @param string $event
     * @param string|callable $callback
     * @return void
     */
    public function removeListener(
        string $event,
        string|callable $callback
    ): void;

    /**
     * Get listener priority.
     *
     * @param string $event
     * @param string|callable $callback
     * @return int|false
     */
    public function getListenerPriority(
        string $event,
        string|callable $callback,
    ): int|false;

    /**
     * Check if a listener is attached to an event.
     *
     * @param string $event
     * @param string|callable $callback
     * @return bool
     */
    public function hasListener(
        string $event,
        string|callable $callback
    ): bool;

    /**
     * Get all listeners attached to an event.
     *
     * @param string $event
     * @return array<string|callable>
     */
    public function getListeners(string $event): array;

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
