<?php

namespace Square\Table;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class SquarePricingTableFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new SquarePricingTable(SquarePricingTable::NAME, $sm->get('Laminas\Db\Adapter\Adapter'));
    }

}