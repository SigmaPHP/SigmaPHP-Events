<?php

namespace SigmaPHP\Events;

use SigmaPHP\Events\Interfaces\DispatcherInterface;
use SigmaPHP\Events\Interfaces\EventInterface;
use SigmaPHP\Events\Exceptions\EventNotFoundException;
use SigmaPHP\Events\Exceptions\InvalidListenerException;
use SigmaPHP\Events\Exceptions\ListenerNotFoundException;
use SigmaPHP\Events\Interfaces\ListenerInterface;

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
     * @param string $event
     * @param string|callable $callback
     * @param int $priority
     * @return void
     */
    public function addListener(
        string $event,
        string|callable $callback,
        int $priority = 0
    ): void {
        $order = empty($this->listeners[$event]) ? 1 :
            count($this->listeners[$event]) + 1;

        $this->listeners[$event][$this->getClosureHash($callback)] = [
            'callback' => $callback,
            'priority' => $priority,
            'order' => $order,
        ];

        $this->orderListeners($event);
    }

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
    ): void {
        if (!isset($this->listeners[$event])) {
            throw new EventNotFoundException(
                "Listener {$callback} couldn't be removed, " .
                "since no listeners are attached to event {$event}"
            );
        }

        if (!isset($this->listeners[$event][$this->getClosureHash($callback)]))
        {
            throw new ListenerNotFoundException(
                "The listener {$callback} is not attached to event {$event}"
            );
        }

        unset($this->listeners[$event][$this->getClosureHash($callback)]);

        $this->orderListeners($event);
    }

    /**
     * Get listener priority.
     *
     * @param string $event
     * @param string|callable $callback
     * @return int|false
     */
    public function getListenerPriority(
        string $event,
        string|callable $callback
    ): int|false {
        return $this->hasListener($event, $callback) ?
            $this->
                listeners[$event][$this->getClosureHash($callback)]['priority']
            : false;
    }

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
    ): bool {
        return isset(
            $this->listeners[$event][$this->getClosureHash($callback)]
        );
    }

    /**
     * Get all listeners attached to an event.
     *
     * @param string $event
     * @return array<string|callable>
     */
    public function getListeners(string $event = ''): array
    {
        if (!isset($this->listeners[$event])) {
            return $this->listeners;
        }

        return $this->listeners[$event];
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
        $eventName = is_string($event) ? $event : $event::class;

        // we might have some events dispatched without any listeners attached
        // to them, which is fine, specially inside the framework core!
        if (!isset($this->listeners[$eventName])) {
            return $event;
        }

        // please note: only class-based listeners will receive an instance
        // of the event object, function/closure based listeners doesn't support
        // this functionality, instead the developer could implement it manually
        // with some global variables!
        foreach ($this->listeners[$eventName] as $listener) {
            // if the callback is not a defined class or a function then report!
            if (!is_callable($listener['callback']) &&
                !function_exists($listener['callback']) &&
                !class_exists($listener['callback'])
            ) {
                throw new ListenerNotFoundException(
                    "Unknown listener {$listener['callback']}"
                );
            }

            if (!is_callable($listener['callback'])) {
                // class-based listeners MUST be implementing ListenerInterface
                if (!is_subclass_of(
                        $listener['callback'], ListenerInterface::class
                    )
                ) {
                    throw new InvalidListenerException(
                        "Invalid listener {$listener['callback']}. " .
                        "Class-based listeners MUST implement ListenerInterface"
                    );
                }

                // class-based listeners only accepts object-based events!
                if (!is_object($event)) {
                    throw new \RuntimeException(
                        "Invalid event was passed to listener " .
                        "{$listener['callback']}." .
                        "Class-based listeners accept only event of type object"
                    );
                }

                (new $listener['callback']())->handle($event);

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
     * Order listeners by their priorities.
     *
     * @param string $event
     * @return void
     */
    protected function orderListeners(string $event): void
    {
        $priority = array_column($this->listeners[$event], 'priority');
        $order = array_column($this->listeners[$event], 'order');

        array_multisort(
            $priority,
            SORT_DESC,
            $order,
            SORT_ASC,
            $this->listeners[$event]
        );
    }

    /**
     * Get closure/function unique hash.
     *
     * Since PHP currently doesn't support closure hashing. We use this method
     * to identify closures in order to enable the dispatcher to remove
     * non-class based listeners.
     *
     * @param string|callable $callback
     * @return string
     */
    protected function getClosureHash(string|callable $callback): string
    {
        if (!is_callable($callback)) {
            return $callback;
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
