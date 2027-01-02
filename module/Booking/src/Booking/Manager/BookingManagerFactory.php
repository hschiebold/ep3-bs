<?php

namespace Booking\Manager;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class BookingManagerFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new BookingManager(
            $sm->get('Booking\Table\BookingTable'),
            $sm->get('Booking\Table\BookingMetaTable'));
    }

}