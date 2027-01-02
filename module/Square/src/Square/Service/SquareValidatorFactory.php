<?php

namespace Square\Service;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class SquareValidatorFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new SquareValidator(
            $sm->get('Booking\Manager\BookingManager'),
            $sm->get('Booking\Manager\ReservationManager'),
            $sm->get('Event\Manager\EventManager'),
            $sm->get('Square\Manager\SquareManager'),
            $sm->get('User\Manager\UserSessionManager'),
            $sm->get('Base\Manager\OptionManager'));
    }

}
