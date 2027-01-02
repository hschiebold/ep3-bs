<?php

namespace Event\Manager;

use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class EventManagerFactory implements FactoryInterface
{

    public function __invoke(ContainerInterface $sm, $requestedName, ?array $options = null)
    {
        return new EventManager(
            $sm->get('Event\Table\EventTable'),
            $sm->get('Event\Table\EventMetaTable'),
            $sm->get('Base\Manager\ConfigManager')->need('i18n.locale'));
    }

}