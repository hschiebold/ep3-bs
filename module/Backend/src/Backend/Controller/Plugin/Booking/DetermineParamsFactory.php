<?php

namespace Backend\Controller\Plugin\Booking;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class DetermineParamsFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new DetermineParams(
            $sm->get('Booking\Manager\BookingManager'),
            $sm->get('Booking\Manager\ReservationManager'),
            $sm->get('Square\Manager\SquareManager'),
            $sm->get('User\Manager\UserManager'));
    }

}