<?php

namespace Backend\View\Helper\Booking;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class BookingFormatFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new BookingFormat($sm->get('Square\Manager\SquareManager'), $sm->get('Booking\Manager\Booking\BillManager'), $sm->get('User\Manager\UserManager'));
    }

}
