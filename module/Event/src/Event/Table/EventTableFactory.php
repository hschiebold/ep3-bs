<?php

namespace Event\Table;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class EventTableFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new EventTable(EventTable::NAME, $sm->get('Laminas\Db\Adapter\Adapter'));
    }

}