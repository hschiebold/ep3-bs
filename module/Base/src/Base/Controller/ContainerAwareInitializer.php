<?php

namespace Base\Controller;

use Laminas\ServiceManager\Initializer\InitializerInterface;
use Psr\Container\ContainerInterface;

class ContainerAwareInitializer implements InitializerInterface
{

    public function __invoke(ContainerInterface $container, $instance)
    {
        if (method_exists($instance, 'setServiceLocator')) {
            $instance->setServiceLocator($container);
        }
    }

}
