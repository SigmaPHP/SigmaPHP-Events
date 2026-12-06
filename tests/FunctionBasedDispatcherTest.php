<?php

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
        $propertyReflection->setAccessible(true);

        return $propertyReflection->getValue($object);
    }

    /**
     * Test attach a listener to event.
     *
     * @runInSeparateProcess
     * @return void
     */
    public function testAttachListenerToEvents(): void
    {}

    /**
     * Test listener could be a closure.
     *
     * @runInSeparateProcess
     * @return void
     */
    public function testListenerCouldBeAClosure(): void
    {}

    /**
     * Test listener could be an arrow function.
     *
     * @runInSeparateProcess
     * @return void
     */
    public function testListenerCouldBeAnArrowFunction(): void
    {}

    /**
     * Test remove listener.
     *
     * @runInSeparateProcess
     * @return void
     */
    public function testRemoveListener(): void
    {}

    /**
     * Test listener priority.
     *
     * @runInSeparateProcess
     * @return void
     */
    public function testListenerPriority(): void
    {}

    /**
     * Test check if listener exists.
     *
     * @runInSeparateProcess
     * @return void
     */
    public function testCheckIfListenerExists(): void
    {}

    /**
     * Test get event's listeners.
     *
     * @runInSeparateProcess
     * @return void
     */
    public function testGetEventListeners(): void
    {}

    /**
     * Test dispatch.
     *
     * @runInSeparateProcess
     * @return void
     */
    public function testDispatch(): void
    {}

    /**
     * Test halted propagation.
     *
     * @runInSeparateProcess
     * @return void
     */
    public function testHaltedPropagation(): void
    {}
}
