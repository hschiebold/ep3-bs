<?php

namespace Booking\Table\Booking;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class BillTableFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new BillTable(BillTable::NAME, $sm->get('Laminas\Db\Adapter\Adapter'));
    }

}