<?php

namespace SigmaPHP\Events\Tests;

/**
 * Property Inspector Trait.
 */
trait PropertyInspectorTrait
{
    /**
     * Get value of private property.
     *
     * @param mixed $object
     * @param string $property
     * @return mixed
     */
    public function getPrivatePropertyValue($object, $property)
    {
        $objectReflection = new \ReflectionClass($object);
        $propertyReflection = $objectReflection->getProperty($property);

        // only for PHP 8.0
        if ((PHP_VERSION_ID >= 80000) && (PHP_VERSION_ID < 80100)) {
            $propertyReflection->setAccessible(true);
        }

        return $propertyReflection->getValue($object);
    }
}
