<?php

use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\TestCase;
use SigmaPHP\Events\Dispatcher;

/**
 * Dispatcher Test (Using Functions and Closures)
 */
class FunctionBasedDispatcherTest extends TestCase
{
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
    * Get value of private property.
    *
    * @param mixed $object
    * @param string $property
    * @return mixed
    */
    private function getPrivatePropertyValue($object, $property)
    {
        $objectReflection = new \ReflectionClass($object);
        $propertyReflection = $objectReflection->getProperty($property);

        return $propertyReflection->getValue($object);
    }

    /**
     * Test attach a listener to event.
     *
     * @runInSeparateProcess
     * @return void
     */
    #[RunInSeparateProcess]
    public function testAttachListenerToEvents(): void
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
     * @runInSeparateProcess
     * @return void
     */
    #[RunInSeparateProcess]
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
     * @runInSeparateProcess
     * @return void
     */
    #[RunInSeparateProcess]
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
     * @runInSeparateProcess
     * @return void
     */
    #[RunInSeparateProcess]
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
     * Test listener priority.
     *
     * @runInSeparateProcess
     * @return void
     */
    #[RunInSeparateProcess]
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
     * Test check if listener exists.
     *
     * @runInSeparateProcess
     * @return void
     */
    #[RunInSeparateProcess]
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
     * @runInSeparateProcess
     * @return void
     */
    #[RunInSeparateProcess]
    public function testGetEventListeners(): void
    {
        $listener1 = function ($a, $b) {
            return $a + $b;
        };

        $listener2 = fn($a, $b) => $a + $b;

        $this->dispatcher->addListener('test', $listener1);
        $this->dispatcher->addListener('test', $listener2);

        $listeners = $this->getPrivatePropertyValue(
            $this->dispatcher,
            'listeners'
        );

        $this->assertCount(2, $listeners['test']);
    }

    /**
     * Test dispatch.
     *
     * @runInSeparateProcess
     * @return void
     */
    #[RunInSeparateProcess]
    public function testDispatch(): void
    {
        $listener1 = function () {
            echo 'Hello ';
        };

        $listener2 = fn($name) => print($name);

        $this->dispatcher->addListener('foo', 'doSomething');

        $this->dispatcher->dispatch('foo', [5, 6]);

        // since both listeners will have priority 0, their order in the array
        // will decide which goes first
        $this->dispatcher->addListener('test', $listener2);
        $this->dispatcher->addListener('test', $listener1);

        $this->dispatcher->dispatch('test', ['ahmed']);

        $this->expectOutputString("11\nHello ahmed");
    }

    /**
     * Test dispatch prioritized listeners.
     *
     * @runInSeparateProcess
     * @return void
     */
    #[RunInSeparateProcess]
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
     * @runInSeparateProcess
     * @return void
     */
    #[RunInSeparateProcess]
    public function testHaltedPropagation(): void
    {
        $listener1 = function () {
            echo 'Hello ';
            return false;
        };

        $listener2 = fn($name) => print($name);

        $this->dispatcher->addListener('test', $listener1, 1);
        $this->dispatcher->addListener('test', $listener2);

        $this->dispatcher->dispatch('test', ['ahmed']);

        $this->expectOutputString('Hello ');
    }
}

// example for a function based listeners
function doSomething(int $a, int $b): void {
    echo ($a + $b) . "\n";
}
