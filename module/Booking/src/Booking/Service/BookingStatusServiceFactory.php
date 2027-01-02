<?php

namespace Booking\Service;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class BookingStatusServiceFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new BookingStatusService($sm->get('Base\Manager\OptionManager'));
    }

}
