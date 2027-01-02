<?php

namespace Backend\View\Helper\Event;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class EventFormatFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new EventFormat($sm->get('Square\Manager\SquareManager'));
    }

}