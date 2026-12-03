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
     * Test dispatcher.
     *
     * @runInSeparateProcess
     * @return void
     */
    public function testDispatcher(): void
    {
        $this->dispatcher->addListener('test', function () {
            echo "Test #1\n";
            return false;
        }, 5);

        $this->dispatcher->addListener('test', function () {
            echo "Test #2\n";
        }, 1);

        $this->dispatcher->addListener('test', function () {
            echo "Test #3\n";
        }, 8);

        $this->dispatcher->dispatch('test');

        $foo = function () {
            echo "Test #3\n";
        };

        // $this->dispatcher->removeListener('test', $foo);

        // var_dump($this->dispatcher->getListeners('test'));
        // var_dump($this->dispatcher->hasListener('test', $foo));
        // var_dump($this->dispatcher->getListenerPriority('test', $foo));
    }
}
