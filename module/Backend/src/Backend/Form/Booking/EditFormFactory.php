<?php

namespace Backend\Form\Booking;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class EditFormFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new EditForm(
            $sm->get('Booking\Service\BookingStatusService'),
            $sm->get('Square\Manager\SquareManager'));
    }

}
