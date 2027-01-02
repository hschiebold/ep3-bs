<?php

namespace Booking\Manager\Booking;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class BillManagerFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new BillManager($sm->get('Booking\Table\Booking\BillTable'));
    }

}