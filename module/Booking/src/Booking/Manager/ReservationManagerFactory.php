<?php

namespace Booking\Manager;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class ReservationManagerFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new ReservationManager(
            $sm->get('Booking\Table\ReservationTable'),
            $sm->get('Booking\Table\ReservationMetaTable'),
            $sm->get('Square\Manager\SquareManager'));
    }

}