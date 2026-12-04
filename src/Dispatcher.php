<?php

namespace SigmaPHP\Events;

/**
 * Dispatcher class.
 */
class Dispatcher
{
    /**
     * @var array<object> $dispatcher
     */
    protected array $listeners = [];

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
    ): void {
        $eventName = $this->getEventName($event);

        $this->listeners[$eventName][$this->getClosureHash($callback)] = [
            'callback' => $callback,
            'priority' => $priority,
        ];

        $this->listeners[$eventName] = $this->orderListeners(
            $this->listeners[$eventName]
        );
    }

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
    ): void {
        $eventName = $this->getEventName($event);

        unset($this->listeners[$eventName][$this->getClosureHash($callback)]);

        $this->listeners[$eventName] = $this->orderListeners(
            $this->listeners[$eventName]
        );
    }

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
    ): int {
        $eventName = $this->getEventName($event);

        return $this->
            listeners[$eventName][$this->getClosureHash($callback)]['priority'];
    }

    /**
     * Check if a listener is attached to an event.
     *
     * @param object|string $event
     * @param callable $callback
     * @return bool
     */
    public function hasListener(object|string $event, callable $callback): bool
    {
        $eventName = $this->getEventName($event);

        return isset(
            $this->listeners[$eventName][$this->getClosureHash($callback)]
        );
    }

    /**
     * Get all listeners attached to an event.
     *
     * @param object|string $event
     * @return array<object>
     */
    public function getListeners(object|string $event): array
    {
        return $this->listeners[$this->getEventName($event)];
    }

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
    ): object|string {
        // handle Event class and other Stoppable stuff!!!
        // also return false from any listener could stop the dispatching!
        $eventName = $this->getEventName($event);

        foreach ($this->listeners[$eventName] as $listener) {
            $return = call_user_func($listener['callback'], $params);

            if ($return === false) {
                break;
            }
        }

        return $event;
    }

    /**
     * Get event name.
     *
     * @param object|string $event
     * @return string
     */
    protected function getEventName(object|string $event): string
    {
        return (!is_string($event)) ? $event::class : $event;
    }

    /**
     * Order an array of listeners by their priorities.
     *
     * @param array<object> $listeners
     * @return array<object>
     */
    protected function orderListeners(array $listeners): array
    {
        $cols = array_column($listeners, 'priority');

        array_multisort($cols, SORT_DESC, $listeners);

        return $listeners;
    }

    /**
     * Get closure/function unique hash.
     *
     * Since PHP currently doesn't support closure hashing. We use this method
     * to identify closures in order to enable the dispatcher to remove
     * non-class based listeners, beside other benefits like fetch listeners.
     *
     * @param callable $callback
     * @return string
     */
    protected function getClosureHash(callable $callback): string
    {
        // we read the source code of the closure/function and literally simple
        // hash function "md5" to make a unique hash for them.
        //
        // and yes i know, if two closures are defined on the same line
        // this method will not work!
        //
        // but again who writes 2 closures on same line :D

        $reflection = new \ReflectionFunction($callback);

        $filename = $reflection->getFileName();
        $startLine = $reflection->getStartLine();
        $endLine = $reflection->getEndLine() - 1;

        $fileLines = file($filename);

        $callbackLines = array_slice(
            $fileLines,
            $startLine,
            $endLine - $startLine
        );

        $callbackString = implode("", $callbackLines);

        return md5($callbackString);
    }
}
