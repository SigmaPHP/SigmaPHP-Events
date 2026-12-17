<?php

use PHPUnit\Framework\TestCase;
use SigmaPHP\Events\Dispatcher;
use SigmaPHP\Events\Exceptions\EventNotFoundException;
use SigmaPHP\Events\Exceptions\ListenerNotFoundException;
use SigmaPHP\Events\Tests\PropertyInspectorTrait;

/**
 * Dispatcher Test (Using Functions and Closures)
 */
class FunctionBasedDispatcherTest extends TestCase
{
    use PropertyInspectorTrait;

    /**
     * @var Dispatcher $dispatcher
     */
    protected Dispatcher $dispatcher;

    /**
     * FunctionBasedDispatcherTest SetUp.
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();

        $this->dispatcher = new Dispatcher();
    }

    /**
     * Test listener could be a function name.
     *
     * @return void
     */
    public function testListenerCouldBeAFunctionName(): void
    {
        $this->dispatcher->addListener('test', 'doSomething');

        $this->assertTrue(array_key_exists(
            'test',
            $this->getPrivatePropertyValue($this->dispatcher, 'listeners')
        ));

        $listeners = $this->getPrivatePropertyValue(
            $this->dispatcher,
            'listeners'
        );

        $this->assertCount(1, $listeners['test']);
    }

    /**
     * Test listener could be a closure.
     *
     * @return void
     */
    public function testListenerCouldBeAClosure(): void
    {
        $this->dispatcher->addListener('test', function ($a, $b) {
            return $a + $b;
        });

        $this->assertTrue(array_key_exists(
            'test',
            $this->getPrivatePropertyValue($this->dispatcher, 'listeners')
        ));

        $listeners = $this->getPrivatePropertyValue(
            $this->dispatcher,
            'listeners'
        );

        $this->assertCount(1, $listeners['test']);
    }

    /**
     * Test listener could be an arrow function.
     *
     * @return void
     */
    public function testListenerCouldBeAnArrowFunction(): void
    {
        $this->dispatcher->addListener('test', fn($a, $b) => $a + $b);

        $this->assertTrue(array_key_exists(
            'test',
            $this->getPrivatePropertyValue($this->dispatcher, 'listeners')
        ));

        $listeners = $this->getPrivatePropertyValue(
            $this->dispatcher,
            'listeners'
        );

        $this->assertCount(1, $listeners['test']);
    }

    /**
     * Test remove listener.
     *
     * @return void
     */
    public function testRemoveListener(): void
    {
        $listener1 = function ($a, $b) {
            return $a + $b;
        };

        $listener2 = fn($a, $b) => $a + $b;

        $this->dispatcher->addListener('test', $listener1);
        $this->dispatcher->addListener('test', $listener2);

        $this->dispatcher->removeListener('test', $listener1);

        $this->assertCount(
            1,
            $this->getPrivatePropertyValue($this->dispatcher, 'listeners')
        );

        $this->dispatcher->removeListener('test', $listener2);

        // when removing the last listener registered for an event
        // the event will still exists in the listeners array, BUT
        // the listeners attached for that event is non!
        $this->assertTrue(array_key_exists(
            'test',
            $this->getPrivatePropertyValue($this->dispatcher, 'listeners')
        ));

        $listeners = $this->getPrivatePropertyValue(
            $this->dispatcher,
            'listeners'
        );

        $this->assertEmpty($listeners['test']);
    }

    /**
     * Test exception will be thrown in remove if the event is not found.
     *
     * @return void
     */
    public function testExceptionWillBeThrownInRemoveIfEventIsNotFound(): void
    {
        $this->expectException(EventNotFoundException::class);
        $this->dispatcher->removeListener('unknown', 'doSomething');
    }

    /**
     * Test exception will be thrown if the removed listener is not found.
     *
     * @return void
     */
    public function testExceptionWillBeThrownIfRemovedListenerIsNotFound(): void
    {
        $this->expectException(ListenerNotFoundException::class);

        $this->dispatcher->addListener('test', 'doSomething');
        $this->dispatcher->removeListener('test', 'doesNotExist');
    }

    /**
     * Test listener priority.
     *
     * @return void
     */
    public function testListenerPriority(): void
    {
        $listener = function ($a, $b) {
            return $a + $b;
        };

        $this->dispatcher->addListener('test', $listener, -1);

        $this->assertEquals(
            -1,
            $this->dispatcher->getListenerPriority('test', $listener)
        );
    }

    /**
     * Test listener priority will be returned as false if the listener doesn't
     * exist.
     *
     * @return void
     */
    public function testPriorityWillBeReturnedAsFalseIfListenerNotExist(): void
    {
        $this->dispatcher->addListener('test', 'doSomething');

        $this->assertEquals(
            false,
            $this->dispatcher->getListenerPriority('test', 'doesNotExist')
        );
    }

    /**
     * Test check if listener exists.
     *
     * @return void
     */
    public function testCheckIfListenerExists(): void
    {
        $listener = function ($a, $b) {
            return $a + $b;
        };

        $this->dispatcher->addListener('test', $listener, -1);

        $this->assertTrue(
            $this->dispatcher->hasListener('test', $listener)
        );
    }

    /**
     * Test get event's listeners.
     *
     * @return void
     */
    public function testGetEventListeners(): void
    {
        $listener1 = function ($a, $b) {
            return $a + $b;
        };

        $listener2 = fn($a, $b) => $a + $b;

        $this->dispatcher->addListener('test', $listener1);
        $this->dispatcher->addListener('test', $listener2);

        $this->assertCount(2, $this->dispatcher->getListeners('test'));
    }

    /**
     * Test get all listeners.
     *
     * @return void
     */
    public function testGetAllListeners(): void
    {
        $listener1 = function ($a, $b) {
            return $a + $b;
        };

        $listener2 = fn($a, $b) => $a + $b;

        $this->dispatcher->addListener('foo', $listener1);
        $this->dispatcher->addListener('bar', $listener2);
        $this->dispatcher->addListener('bar', 'doSomething');

        // grouped by event
        $this->assertCount(2, $this->dispatcher->getListeners());
    }

    /**
     * Test dispatch.
     *
     * @return void
     */
    public function testDispatch(): void
    {
        $listener1 = function () {
            echo 'Hello ';
        };

        $listener2 = fn($name) => print($name);

        $this->dispatcher->addListener('foo', 'doSomething');

        $this->dispatcher->dispatch('foo', [5, 6]);

        $this->dispatcher->addListener('test', $listener1);
        $this->dispatcher->addListener('test', $listener2);

        $this->dispatcher->dispatch('test', ['ahmed']);

        $this->expectOutputString("11\nHello ahmed");
    }

    /**
     * Test dispatch prioritized listeners.
     *
     * @return void
     */
    public function testDispatchPrioritizedListeners(): void
    {
        $listener1 = function () {
            echo 'Hello ';
        };

        $listener2 = fn($name) => print($name);

        $this->dispatcher->addListener('test', $listener1, 1);
        $this->dispatcher->addListener('test', $listener2, -10);

        $this->dispatcher->dispatch('test', ['ahmed']);

        $this->expectOutputString('Hello ahmed');
    }

    /**
     * Test halted propagation.
     *
     * @return void
     */
    public function testHaltedPropagation(): void
    {
        $listener1 = function () {
            echo 'Hello ';
            return false;
        };

        $listener2 = fn($name) => print($name);

        $this->dispatcher->addListener('test', $listener1);
        $this->dispatcher->addListener('test', $listener2);

        $this->dispatcher->dispatch('test', ['ahmed']);

        $this->expectOutputString('Hello ');
    }

    /**
     * Test exception will be thrown if the listener is not found during
     * dispatch.
     *
     * @return void
     */
    public function testExceptionWillBeThrownIfListenerNotFoundDuringDispatch()
    : void {
        $this->expectException(ListenerNotFoundException::class);

        $this->dispatcher->addListener('test', 'doesNotExist');

        $this->dispatcher->dispatch('test');
    }
}

// example for a function based listeners
function doSomething(int $a, int $b): void {
    echo ($a + $b) . "\n";
}
