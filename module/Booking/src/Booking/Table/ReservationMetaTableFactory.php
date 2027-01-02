<?php

namespace Booking\Table;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class ReservationMetaTableFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new ReservationMetaTable(ReservationMetaTable::NAME, $sm->get('Laminas\Db\Adapter\Adapter'));
    }

}