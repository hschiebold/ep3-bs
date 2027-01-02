<?php

namespace Event\Table;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class EventMetaTableFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new EventMetaTable(EventMetaTable::NAME, $sm->get('Laminas\Db\Adapter\Adapter'));
    }

}