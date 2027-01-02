<?php

namespace Base\Service;

use Laminas\ServiceManager\Initializer\InitializerInterface;
use Psr\Container\ContainerInterface;

class AbstractServiceInitializer implements InitializerInterface
{

    public function __invoke(ContainerInterface $sm, $instance)
    {
        if ($instance instanceof AbstractService) {
            $instance->setTranslator($sm->get('Translator'));
        }
    }

}
