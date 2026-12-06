<?php

namespace SigmaPHP\Events;

use SigmaPHP\Events\Interfaces\DispatcherInterface;
use SigmaPHP\Events\Interfaces\EventInterface;
use SigmaPHP\Events\Interfaces\ListenerInterface;
use SigmaPHP\Events\Event;

/**
 * Dispatcher class.
 */
class Dispatcher implements DispatcherInterface
{
    /**
     * @var array $listeners
     */
    protected array $listeners = [];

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
    ): void {
        $eventName = $this->getEventName($event);

        $this->listeners[$eventName][$this->getClosureHash($callback)] = [
            'callback' => $callback,
            'priority' => $priority,
        ];

        $this->orderListeners($eventName);
    }

    /**
     * Remove a listener attached to an event.
     *
     * @param object<EventInterface>|string $event
     * @param object<ListenerInterface>|callable $callback
     * @return void
     */
    public function removeListener(
        object|string $event,
        object|callable $callback
    ): void {
        $eventName = $this->getEventName($event);

        unset($this->listeners[$eventName][$this->getClosureHash($callback)]);

        $this->orderListeners($eventName);
    }

    /**
     * Get listener priority.
     *
     * @param object<EventInterface>|string $event
     * @param object<ListenerInterface>|callable $callback
     * @return int
     */
    public function getListenerPriority(
        object|string $event,
        object|callable $callback
    ): int {
        $eventName = $this->getEventName($event);

        return $this->
            listeners[$eventName][$this->getClosureHash($callback)]['priority'];
    }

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
    ): bool {
        $eventName = $this->getEventName($event);

        return isset(
            $this->listeners[$eventName][$this->getClosureHash($callback)]
        );
    }

    /**
     * Get all listeners attached to an event.
     *
     * @param object<EventInterface>|string $event
     * @return array<object<ListenerInterface>|callable>
     */
    public function getListeners(object|string $event): array
    {
        return $this->listeners[$this->getEventName($event)];
    }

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
    ): object|string {
        $eventName = $this->getEventName($event);

        // please note: only class-based listeners will receive an instance
        // of the event object, function/closure based listeners doesn't support
        // this functionality, instead the developer could implement it manually
        // with some global variables!
        foreach ($this->listeners[$eventName] as $listener) {
            if (!is_callable($listener['callback'])) {
                $listener['callback']->handle($event);

                // if the listener under processing stopped the propagation
                // we should halt the execution and return the event object
                // to the emitter
                if (is_object($event) && $event->isPropagationStopped()) {
                    return $event;
                }
            } else {
                // for function/closure based listeners, they just need to
                // return false to stop the propagation!
                //
                // and while call_user_func()` function for historical reasons
                // has this weird behavior of returning "false" on failure!!
                // we will use `is_callable()` function first to make sure
                // that the callback is valid before calling
                $result = call_user_func($listener['callback'], ...$params);

                if ($result === false) {
                    return $event;
                }
            }
        }

        return $event;
    }

    /**
     * Get event name.
     *
     * @param object<EventInterface>|string $event
     * @return string
     */
    protected function getEventName(object|string $event): string
    {
        return is_string($event) ? $event : $event::class;
    }

    /**
     * Order listeners by their priorities.
     *
     * @param object<EventInterface>|string $event
     * @return void
     */
    protected function orderListeners(object|string $event): void
    {
        $eventName = $this->getEventName($event);
        $cols = array_column($this->listeners[$eventName], 'priority');

        array_multisort($cols, SORT_DESC, $this->listeners[$eventName]);
    }

    /**
     * Get closure/function unique hash.
     *
     * Since PHP currently doesn't support closure hashing. We use this method
     * to identify closures in order to enable the dispatcher to remove
     * non-class based listeners, beside other benefits like fetch listeners.
     *
     * @param object<ListenerInterface>|callable $callback
     * @return string
     */
    protected function getClosureHash(object|callable $callback): string
    {
        // if the $callback is just an object, we return the hash of that
        // object's id. If it's a closure/function, then we move to the basic
        // dark magic below
        if (is_object($callback)) {
            return md5(spl_object_id($callback));
        }

        // we read the source code of the closure/function and literally simple
        // hash function "md5" to make a unique hash for them.
        //
        // and yes i know, if two closures are defined on the same line
        // this method will not work!
        //
        // but again who writes 2 closures on same line :D
        $reflection = new \ReflectionFunction($callback);

        $filename  = $reflection->getFileName();
        $startLine = $reflection->getStartLine();
        $endLine   = $reflection->getEndLine() - 1;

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
