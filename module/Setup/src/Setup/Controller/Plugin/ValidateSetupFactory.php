<?php

namespace Setup\Controller\Plugin;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class ValidateSetupFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new ValidateSetup(
            $sm,
            $sm->get('Laminas\Db\Adapter\Adapter'));
    }

}