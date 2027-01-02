<?php

namespace Base\Manager;

use Laminas\ServiceManager\Initializer\InitializerInterface;
use Psr\Container\ContainerInterface;

class AbstractManagerInitializer implements InitializerInterface
{

    public function __invoke(ContainerInterface $sm, $instance)
    {
        if ($instance instanceof AbstractManager) {
            $instance->setTranslator($sm->get('Translator'));
        }
    }

}
