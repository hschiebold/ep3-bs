<?php

namespace Backend\Controller\Plugin\Booking;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class CreateFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        $serviceManager = $sm;

        return new Create(
            $serviceManager->get('Booking\Manager\BookingManager'),
            $serviceManager->get('Booking\Manager\ReservationManager'),
            $serviceManager->get('Square\Manager\SquareManager'),
            $serviceManager->get('User\Manager\UserManager'),
            $serviceManager->get('Laminas\Db\Adapter\Adapter')->getDriver()->getConnection());
    }

}