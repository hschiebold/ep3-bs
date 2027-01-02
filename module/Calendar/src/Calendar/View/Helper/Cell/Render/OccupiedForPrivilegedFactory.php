<?php

namespace Calendar\View\Helper\Cell\Render;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class OccupiedForPrivilegedFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new OccupiedForPrivileged($sm->get('Booking\Service\BookingStatusService'));
    }

}
