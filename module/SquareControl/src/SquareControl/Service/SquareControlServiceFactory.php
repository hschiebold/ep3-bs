<?php

namespace SquareControl\Service;

use Laminas\ServiceManager\FactoryInterface;
use Laminas\ServiceManager\ServiceLocatorInterface;

class SquareControlServiceFactory implements FactoryInterface
{

    public function createService(ServiceLocatorInterface $sm)
    {
        $configManager = $sm->get('Base\Manager\ConfigManager');
        $optionManager = $sm->get('Base\Manager\OptionManager');
        $bookingManager = $sm->get('Booking\Manager\BookingManager');
        $reservationManager = $sm->get('Booking\Manager\ReservationManager');

        return new SquareControlService($configManager, $optionManager, $bookingManager, $reservationManager);
    }

}
