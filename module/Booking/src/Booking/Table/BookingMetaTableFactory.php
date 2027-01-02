<?php

namespace Booking\Table;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class BookingMetaTableFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new BookingMetaTable(BookingMetaTable::NAME, $sm->get('Laminas\Db\Adapter\Adapter'));
    }

}