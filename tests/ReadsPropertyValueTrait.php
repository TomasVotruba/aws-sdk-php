<?php
namespace Aws\Test;

/**
 * @internal
 */
trait ReadsPropertyValueTrait
{
    private function getPropertyValue(object $object, string $propertyName): mixed
    {
        $class = new \ReflectionClass($object);
        while (!$class->hasProperty($propertyName) && $class->getParentClass()) {
            $class = $class->getParentClass();
        }

        return $class->getProperty($propertyName)->getValue($object);
    }
}
