<?php

use PHPUnit\Framework\TestCase;
use SigmaPHP\Events\Dispatcher;
use SigmaPHP\Events\Exceptions\EventNotFoundException;
use SigmaPHP\Events\Exceptions\InvalidListenerException;
use SigmaPHP\Events\Exceptions\ListenerNotFoundException;
use SigmaPHP\Events\Tests\Examples\NewUserEvent;
use SigmaPHP\Events\Tests\Examples\NewUserListener;
use SigmaPHP\Events\Tests\Examples\WelcomeEmailListener;
use SigmaPHP\Events\Tests\Examples\User;
use SigmaPHP\Events\Tests\Examples\NewOrderEvent;
use SigmaPHP\Events\Tests\Examples\NewOrderListener;
use SigmaPHP\Events\Tests\Examples\ValidateOrderListener;
use SigmaPHP\Events\Tests\Examples\Order;
use SigmaPHP\Events\Tests\PropertyInspectorTrait;

/**
 * Dispatcher Test (Using Classes)
 */
class ClassBasedDispatcherTest extends TestCase
{
    use PropertyInspectorTrait;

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
     * Test attach a listener to event.
     *
     * @return void
     */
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
     * @return void
     */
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
     * @return void
     */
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
     * @return void
     */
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
     * @return void
     */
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

        $this->assertCount(2, $this->dispatcher
            ->getListeners(NewUserEvent::class));
    }

    /**
     * Test get all listeners.
     *
     * @return void
     */
    public function testGetAllListeners(): void
    {
        $this->dispatcher->addListener(
            NewUserEvent::class,
            NewUserListener::class
        );

        $this->dispatcher->addListener(
            NewUserEvent::class,
            WelcomeEmailListener::class
        );

        $this->dispatcher->addListener(
            NewOrderEvent::class,
            NewOrderListener::class
        );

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
     * @return void
     */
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
     * @return void
     */
    public function testHaltedPropagation(): void
    {
        $this->dispatcher->addListener(
            NewOrderEvent::class,
            ValidateOrderListener::class
        );

        $this->dispatcher->addListener(
            NewOrderEvent::class,
            NewOrderListener::class
        );

        $this->dispatcher->dispatch(new NewOrderEvent(
            new Order('joe_doe', 123.4)
        ));

        $this->expectOutputString(
            "Invalid order was created by user joe_doe\n"
        );
    }

    /**
     * Test exception will be thrown if the listener doesn't implement
     * ListenerInterface.
     *
     * @return void
     */
    public function testExceptionBeThrownIfListenerNotImplListenerInterface()
    : void {
        $this->expectException(InvalidListenerException::class);

        $this->dispatcher->addListener(NewOrderEvent::class, stdClass::class);

        $this->dispatcher->dispatch(NewOrderEvent::class);
    }

    /**
     * Test exception will be thrown if a class listener didn't receive object.
     *
     * @return void
     */
    public function testExceptionBeThrownIfAClassListenerDidNotReceiveObject()
    : void {
        $this->expectException(\RuntimeException::class);

        $this->dispatcher->addListener(
            NewOrderEvent::class,
            NewOrderListener::class
        );

        $this->dispatcher->dispatch(NewOrderEvent::class);
    }
}
