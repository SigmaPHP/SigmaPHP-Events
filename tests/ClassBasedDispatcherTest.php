<?php

use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\TestCase;
use SigmaPHP\Events\Dispatcher;
use SigmaPHP\Events\Tests\Examples\NewUserEvent;
use SigmaPHP\Events\Tests\Examples\NewUserListener;
use SigmaPHP\Events\Tests\Examples\WelcomeEmailListener;
use SigmaPHP\Events\Tests\Examples\User;
use SigmaPHP\Events\Tests\Examples\NewOrderEvent;
use SigmaPHP\Events\Tests\Examples\NewOrderListener;
use SigmaPHP\Events\Tests\Examples\ValidateOrderListener;
use SigmaPHP\Events\Tests\Examples\Order;

/**
 * Dispatcher Test (Using Classes)
 */
class ClassBasedDispatcherTest extends TestCase
{
    /**
     * @var Dispatcher $dispatcher
     */
    protected Dispatcher $dispatcher;

    /**
     * ClassBasedDispatcherTest SetUp.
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
        $this->dispatcher->addListener(
            NewUserEvent::class,
            NewUserListener::class
        );

        $this->assertTrue(array_key_exists(
            NewUserEvent::class,
            $this->getPrivatePropertyValue($this->dispatcher, 'listeners')
        ));

        $listeners = $this->getPrivatePropertyValue(
            $this->dispatcher,
            'listeners'
        );

        $this->assertCount(1, $listeners[NewUserEvent::class]);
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
        $this->dispatcher->addListener(
            NewOrderEvent::class,
            NewOrderListener::class
        );

        $this->dispatcher->addListener(
            NewOrderEvent::class,
            ValidateOrderListener::class
        );

        $this->dispatcher->removeListener(
            NewOrderEvent::class,
            ValidateOrderListener::class
        );

        $listeners = $this->getPrivatePropertyValue(
            $this->dispatcher,
            'listeners'
        );

        $this->assertCount(1, $listeners[NewOrderEvent::class]);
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
        $this->dispatcher->addListener(
            NewUserEvent::class,
            NewUserListener::class,
            -1
        );

        $this->assertEquals(
            -1,
            $this->dispatcher->getListenerPriority(
                NewUserEvent::class,
                NewUserListener::class
            )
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
        $this->dispatcher->addListener(
            NewUserEvent::class,
            NewUserListener::class
        );

        $this->assertTrue(
            $this->dispatcher->hasListener(
                NewUserEvent::class,
                NewUserListener::class
            )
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
        $this->dispatcher->addListener(
            NewUserEvent::class,
            NewUserListener::class
        );

        $this->dispatcher->addListener(
            NewUserEvent::class,
            WelcomeEmailListener::class
        );

        $listeners = $this->getPrivatePropertyValue(
            $this->dispatcher,
            'listeners'
        );

        $this->assertCount(2, $listeners[NewUserEvent::class]);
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
        $this->dispatcher->addListener(
            NewUserEvent::class,
            NewUserListener::class
        );

        $this->dispatcher->addListener(
            NewOrderEvent::class,
            NewOrderListener::class
        );

        $this->dispatcher->dispatch(new NewUserEvent(
            new User('joe_doe', 'joe_doe@example.com')
        ));

        $this->dispatcher->dispatch(new NewOrderEvent(
            new Order('joe_doe', 123.4)
        ));

        $this->expectOutputString(
            "New user account was registered with username joe_doe" .
            " and email joe_doe@example.com\nNew order was created by user" .
            " joe_doe with total 123.4\n"
        );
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
        $this->dispatcher->addListener(
            NewUserEvent::class,
            NewUserListener::class,
            -1000
        );

        $this->dispatcher->addListener(
            NewUserEvent::class,
            WelcomeEmailListener::class,
            50
        );

        $this->dispatcher->dispatch(new NewUserEvent(
            new User('joe_doe', 'joe_doe@example.com')
        ));

        $this->expectOutputString(
            "Welcome email was sent to user: joe_doe@example.com\n" .
            "New user account was registered with username joe_doe" .
            " and email joe_doe@example.com\n"
        );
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
        $this->dispatcher->addListener(
            NewOrderEvent::class,
            NewOrderListener::class
        );

        $this->dispatcher->addListener(
            NewOrderEvent::class,
            ValidateOrderListener::class,
            1
        );

        $this->dispatcher->dispatch(new NewOrderEvent(
            new Order('joe_doe', 123.4)
        ));

        $this->expectOutputString(
            "Invalid order was created by user joe_doe\n"
        );
    }
}
