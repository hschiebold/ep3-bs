<?php

namespace Booking\Table;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class BookingTableFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new BookingTable(BookingTable::NAME, $sm->get('Laminas\Db\Adapter\Adapter'));
    }

}