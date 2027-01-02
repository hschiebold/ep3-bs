<?php

namespace Square\Table;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class SquareTableFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new SquareTable(SquareTable::NAME, $sm->get('Laminas\Db\Adapter\Adapter'));
    }

}