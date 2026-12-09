# SigmaPHP-Events

A lightweight PHP library providing implementations of the **PSR-14 Event Dispatcher** standard. Designed to offer a simple, flexible, and extensible approach to event dispatching in PHP applications.

Fully focused on interoperability, clean architecture, and seamless integration with existing PHP ecosystems.

## Features

- **PSR-14 Compliance:** Implements the PHP-FIG PSR-14 Event Dispatcher standard.
- **Event Dispatching:** Dispatch events to their registered listeners.
- **Listener Management:** Register and manage event listeners.
- **Flexible Registration:** Supports multiple listeners per event.
- **Event Priorities:** Control listener execution order (if supported by the implementation).
- **Type Safety:** Leverages PHP's type system for reliable event handling.
- **Interface-Based Design:** Promotes loose coupling through standardized interfaces.
- **Extensibility:** Allows custom dispatcher and listener implementations.
- **Lightweight:** Minimal overhead and dependencies.
- **Framework Agnostic:** Works with any PHP application or framework.
- **Easy Integration:** Simple API for integrating event-driven functionality.
- **Modern PHP:** Built with modern PHP standards and practices.

## Installation

``` 
composer require sigmaphp/sigmaphp-events
```

## Documentation

### Table of Contents

- [Initialization](#initialization)
- [Class-Based Events](#class-based-events)
- [Function-Based Events](#function-based-events)
- [Managing Listeners](#managing-listeners)

`SigmaPHP-Events` supports both class-based events (using event objects and listener classes) and function-based events (using event names and callables such as closures, arrow functions, or named functions).

### Initialization

Create a new `Dispatcher` instance:

```php
<?php

use SigmaPHP\Events\Dispatcher;

$dispatcher = new Dispatcher();
```

### Class-Based Events

Class-based events allow you to encapsulate event data in dedicated event objects and handle them in separate listener classes.

#### 1. Define an Event

Create an event class extending `SigmaPHP\Events\Event` (or implementing `SigmaPHP\Events\Interfaces\EventInterface`):

```php
<?php

namespace App\Events;

use SigmaPHP\Events\Event;

class NewOrderEvent extends Event
{
    public function __construct(
        protected array $order,
    ) {}

    public function getOrder(): array
    {
        return $this->order;
    }
}
```

#### 2. Define a Listener

Create a listener class implementing `SigmaPHP\Events\Interfaces\ListenerInterface`:

```php
<?php

namespace App\Listeners;

use SigmaPHP\Events\Interfaces\ListenerInterface;

class NewOrderListener implements ListenerInterface
{
    public function handle(object $event): void
    {
        $order = $event->getOrder();

        echo "New order #{$order['id']} created.\n";
    }
}
```

#### 3. Register and Dispatch

Attach the listener class to the event class using `addListener()`, then pass an event instance to `dispatch()`:

```php
<?php

use App\Events\NewOrderEvent;
use App\Listeners\NewOrderListener;
use SigmaPHP\Events\Dispatcher;

$dispatcher = new Dispatcher();

$dispatcher->addListener(NewOrderEvent::class, NewOrderListener::class);

$dispatcher->dispatch(new NewOrderEvent(['id' => 101, 'total' => 99.50]));
```

#### 4. Listener Priority

You can pass an integer priority as the third argument to `addListener()` (default is `0`). Listeners with higher priority values execute first; listeners with equal priority execute in registration order:

```php
<?php

use App\Events\NewUserEvent;
use App\Listeners\NewUserListener;
use App\Listeners\WelcomeEmailListener;

// Runs second (lower priority)
$dispatcher->addListener(NewUserEvent::class, NewUserListener::class, -10);

// Runs first (higher priority)
$dispatcher->addListener(NewUserEvent::class, WelcomeEmailListener::class, 50);

$dispatcher->dispatch(new NewUserEvent($user));
```

#### 5. Stopping Propagation

A class-based listener can halt further listener execution by calling `$event->stopPropagation()`:

```php
<?php

namespace App\Listeners;

use SigmaPHP\Events\Interfaces\ListenerInterface;

class ValidateOrderListener implements ListenerInterface
{
    public function handle(object $event): void
    {
        $order = $event->getOrder();

        if ($order['total'] <= 0) {
            echo "Invalid order.\n";
            $event->stopPropagation();
        }
    }
}
```

When `stopPropagation()` is called, any remaining listeners for that event will not be invoked, and `dispatch()` returns the event object.

### Function-Based Events

Function-based events let you bind callables—closures, arrow functions, or named functions—directly to string event names without creating dedicated classes.

#### 1. Register and Dispatch

Register a callable with `addListener()` and pass the event name along with an optional array of arguments to `dispatch()`:

```php
<?php

use SigmaPHP\Events\Dispatcher;

$dispatcher = new Dispatcher();

// Using a closure
$dispatcher->addListener('user.greet', function (string $name) {
    echo "Hello, {$name}!\n";
});

// Using an arrow function
$dispatcher->addListener('user.greet', fn(string $name) => print("Welcome, {$name}!\n"));

$dispatcher->dispatch('user.greet', ['Ahmed']);
```

You can also register a named function by passing its name as a string:

```php
<?php

function sumNumbers(int $a, int $b): void
{
    echo ($a + $b) . "\n";
}

$dispatcher->addListener('math.add', 'sumNumbers');
$dispatcher->dispatch('math.add', [5, 6]); // Outputs: 11
```

#### 2. Listener Priority

Just like class-based listeners, function-based listeners accept a priority integer as the third argument to `addListener()`:

```php
<?php

$dispatcher->addListener('app.init', fn() => print("Second\n"), -10);
$dispatcher->addListener('app.init', fn() => print("First\n"), 10);

$dispatcher->dispatch('app.init');
```

#### 3. Stopping Propagation

For function-based listeners, return `false` from the callable to stop propagation to subsequent listeners:

```php
<?php

$dispatcher->addListener('request.handle', function () {
    echo "Unauthorized\n";
    return false;
});

$dispatcher->addListener('request.handle', function () {
    echo "This will not run\n";
});

$dispatcher->dispatch('request.handle'); // Outputs: Unauthorized
```

### Managing Listeners

The `Dispatcher` provides helper methods to inspect and remove registered listeners. All of these methods support both class-based and function-based listeners (closures, arrow functions, and named functions).

#### Check if a Listener Exists

```php
<?php

// Class-based listener
$exists = $dispatcher->hasListener(NewOrderEvent::class, NewOrderListener::class);

// Function-based listener
$listener = fn() => print("Triggered\n");
$dispatcher->addListener('custom.event', $listener);

$exists = $dispatcher->hasListener('custom.event', $listener);
```

#### Get Listener Priority

```php
<?php

// Class-based listener
$priority = $dispatcher->getListenerPriority(NewOrderEvent::class, NewOrderListener::class);

// Function-based listener
$priority = $dispatcher->getListenerPriority('custom.event', $listener);
```

#### Get All Listeners for an Event

```php
<?php

// Class-based event
$listeners = $dispatcher->getListeners(NewOrderEvent::class);

// Function-based event
$listeners = $dispatcher->getListeners('custom.event');
```

#### Remove a Listener

```php
<?php

// Class-based listener
$dispatcher->removeListener(NewOrderEvent::class, NewOrderListener::class);

// Function-based listener
$dispatcher->removeListener('custom.event', $listener);
```

## License
(SigmaPHP-Events) released under the terms of the MIT license.
