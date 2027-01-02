<?php

namespace Square\Table;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class SquareMetaTableFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new SquareMetaTable(SquareMetaTable::NAME, $sm->get('Laminas\Db\Adapter\Adapter'));
    }

}