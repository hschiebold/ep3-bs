<?php

namespace Square\Table;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class SquareProductTableFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new SquareProductTable(SquareProductTable::NAME, $sm->get('Laminas\Db\Adapter\Adapter'));
    }

}