<?php

namespace Square\Manager;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class SquarePricingManagerFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new SquarePricingManager(
            $sm->get('Square\Table\SquarePricingTable'),
            $sm->get('Square\Manager\SquareManager'));
    }

}